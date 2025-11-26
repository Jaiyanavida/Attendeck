@extends('layouts.app') {{-- Or your custom layout --}}

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Your Attendance History</h1>
    @if($attendances->isEmpty())
        <p>No attendances recorded.</p>
    @else
        <table class="table-auto w-full border">
            <thead>
                <tr>
                    <th class="border px-4 py-2">Subject</th>
                    <th class="border px-4 py-2">Checked In At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $attendance)
                    <tr>
                        <td class="border px-4 py-2">{{ $attendance->subject->name }}</td>
                        <td class="border px-4 py-2">{{ $attendance->checked_in_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $attendances->links() }} {{-- Pagination --}}
    @endif
</div>
@endsection