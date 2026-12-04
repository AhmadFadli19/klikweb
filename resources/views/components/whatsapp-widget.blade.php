@php
    $phone = preg_replace('/\D/', '', \App\Models\SiteSetting::get('whatsapp_number', '6281285244048'));
    $phone = preg_match('/^\d{8,15}$/D', $phone) ? $phone : '6281285244048';
@endphp
<a class="kw-floating-contact whatsapp-contact" href="https://wa.me/{{ $phone }}?text={{ rawurlencode('Halo KlikWeb, saya ingin konsultasi website untuk usaha saya.') }}" target="_blank" rel="noopener noreferrer" aria-label="Konsultasi lewat WhatsApp"><x-whatsapp-icon /><span>Konsultasi</span></a>
