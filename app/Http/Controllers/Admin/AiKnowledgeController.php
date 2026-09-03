<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiKnowledge;
use Illuminate\Http\Request;

class AiKnowledgeController extends Controller
{
    public function index()
    {
        $knowledges = AiKnowledge::orderBy('order', 'asc')->orderBy('created_at', 'desc')->get();
        return view('admin.ai_knowledge.index', compact('knowledges'));
    }

    public function create()
    {
        return view('admin.ai_knowledge.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        AiKnowledge::create([
            'topic' => $request->topic,
            'content' => $request->content,
            'is_active' => $request->has('is_active'),
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.ai-knowledge.index')->with('success', 'Pengetahuan AI Chatbot berhasil ditambahkan.');
    }

    public function edit(AiKnowledge $aiKnowledge)
    {
        return view('admin.ai_knowledge.edit', compact('aiKnowledge'));
    }

    public function update(Request $request, AiKnowledge $aiKnowledge)
    {
        $request->validate([
            'topic' => 'required|string|max:255',
            'content' => 'required|string',
            'order' => 'nullable|integer',
        ]);

        $aiKnowledge->update([
            'topic' => $request->topic,
            'content' => $request->content,
            'is_active' => $request->has('is_active'),
            'order' => $request->order ?? 0,
        ]);

        return redirect()->route('admin.ai-knowledge.index')->with('success', 'Pengetahuan AI Chatbot berhasil diperbarui.');
    }

    public function destroy(AiKnowledge $aiKnowledge)
    {
        $aiKnowledge->delete();
        return redirect()->route('admin.ai-knowledge.index')->with('success', 'Pengetahuan AI Chatbot berhasil dihapus.');
    }

    /**
     * Show Excel / CSV Import Form
     */
    public function importForm()
    {
        return view('admin.ai_knowledge.import');
    }

    /**
     * Process Excel / CSV Upload File
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls|max:5120',
        ]);

        $file = $request->file('file');
        $importedCount = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== FALSE) {
            $rowHeader = fgetcsv($handle, 2000, ',');
            
            while (($data = fgetcsv($handle, 2000, ',')) !== FALSE) {
                if (isset($data[0]) && isset($data[1]) && !empty(trim($data[0])) && !empty(trim($data[1]))) {
                    $topic = trim($data[0]);
                    $content = trim($data[1]);

                    AiKnowledge::updateOrCreate(
                        ['topic' => $topic],
                        [
                            'content' => $content,
                            'is_active' => true,
                            'order' => 0
                        ]
                    );
                    $importedCount++;
                }
            }
            fclose($handle);
        }

        return redirect()->route('admin.ai-knowledge.index')->with('success', "Berhasil mengimpor {$importedCount} data pengetahuan baru dari file Excel/CSV.");
    }
}
