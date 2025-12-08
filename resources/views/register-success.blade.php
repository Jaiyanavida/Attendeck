@extends('components.layout')
@section('content')

<div id="qr-card" class="flex flex-col items-center justify-center h-screen">
  <div class="w-full max-w-md bg-white rounded-lg shadow-md p-6 text-center">
    <h2 class="text-2xl font-bold text-gray-900 mb-4">Registration Successful!</h2>

    <p class="mb-4">Student: <strong>{{ $student->name }}</strong></p>
    <p class="mb-4">Year: {{ $student->year }}, Course: {{ $student->course }}, Department: {{ $student->department }}</p>

    <h3 class="text-lg font-semibold mb-2">Your QR Code:</h3>
    <img src="{{ asset('storage/' . $student->qr_code) }}" alt="QR Code" class="mx-auto">

    <button 
        onclick="downloadCard()" 
        class="mt-4 inline-block bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
        Download QR Card
    </button>
  </div>
</div>

@push('scripts')

{{-- Include html2canvas --}}
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>

<script>
function downloadCard() {
    const card = document.getElementById('qr-card');

    html2canvas(card).then(canvas => {
        const link = document.createElement('a');
        link.download = "qr_card_{{ $student->id }}.png";
        link.href = canvas.toDataURL("image/png");
        link.click();
    });
}
</script>
@endpush

@stop
