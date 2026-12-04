<?php

namespace App\Http\Controllers;

use App\Http\Requests\GenerateWebsiteRequest;
use App\Http\Requests\PublishWebsiteRequest;
use App\Models\SiteSetting;
use App\Services\WebsiteBuilder\GenerationException;
use App\Services\WebsiteBuilder\WebsiteBriefImporter;
use App\Services\WebsiteBuilder\WebsiteDraftGenerator;
use App\Services\WebsiteBuilder\WebsiteRevisionPlanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WebsiteBuilderController extends Controller
{
    public function index(WebsiteDraftGenerator $generator)
    {
        $phone = preg_replace('/\D/', '', SiteSetting::get('whatsapp_number', '6281285244048'));
        $consultation = preg_match('/^\d{8,15}$/D', $phone) ? 'https://wa.me/'.$phone : route('home').'#contact';

        return response()->view('builder.index', ['aiAvailable' => $generator->available(), 'consultation' => $consultation])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    public function import(Request $request, WebsiteBriefImporter $importer)
    {
        $input = $request->validate(['document' => ['required', 'string', 'max:20000']]);
        try {
            $notices = [];
            $brief = $importer->import($input['document'], $notices);

            return response()->json(['brief' => $brief, 'source' => 'ai', 'notices' => $notices])->header('Cache-Control', 'no-store');
        } catch (GenerationException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status)->header('Cache-Control', 'no-store');
        }
    }

    public function store(GenerateWebsiteRequest $request, WebsiteDraftGenerator $generator)
    {
        try {
            return response()->json(['copy' => $generator->generate($request->validated()), 'source' => 'ai'])->header('Cache-Control', 'no-store');
        } catch (GenerationException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status)->header('Cache-Control', 'no-store');
        }
    }

    public function revise(Request $request, WebsiteRevisionPlanner $planner)
    {
        $input = $request->validate([
            'message' => ['required', 'string', 'max:4000'], 'current' => ['required', 'array'],
            'history' => ['sometimes', 'array', 'max:6'], 'history.*' => ['array:role,text'],
            'history.*.role' => ['required', 'in:user,assistant'], 'history.*.text' => ['required', 'string', 'max:1000'],
        ]);
        $current = $input['current'];
        $current['whatsapp'] = $planner->phone((string) ($current['whatsapp'] ?? ''));
        $current = Validator::make($current, (new PublishWebsiteRequest)->rules())->validate();
        unset($current['site_id'], $current['edit_token'], $current['media']);
        foreach (['accent', 'cta'] as $field) {
            if (array_key_exists($field, $current)) {
                $current[$field] = (string) $current[$field];
            }
        }
        foreach (['audience', 'area', 'hours', 'whatsapp'] as $field) {
            $current[$field] = (string) ($current[$field] ?? '');
        }
        foreach (['deadline', 'fulfillment', 'method'] as $field) {
            $current['po'][$field] = (string) ($current['po'][$field] ?? '');
        }
        foreach ($current['items'] as &$item) {
            $item['description'] = (string) ($item['description'] ?? '');
        }
        unset($item);
        $current['copy']['about']['text'] = (string) ($current['copy']['about']['text'] ?? '');
        try {
            return response()->json($planner->revise($current, $input['message'], $input['history'] ?? []))->header('Cache-Control', 'no-store');
        } catch (GenerationException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status)->header('Cache-Control', 'no-store');
        }
    }
}
