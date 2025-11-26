@extends('components.layout')

@section('content')
<div class="container mx-auto p-6">

    {{-- Welcome --}}
    <h1 class="text-3xl font-bold mb-6">
        Welcome, {{ $teacher->fullname ?? 'Teacher' }}!
    </h1>

    {{-- Subjects --}}
    <div class="mb-8">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-xl font-semibold">Your Subjects</h2>
            <button onclick="openModal()" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                Add a Subject
            </button>
        </div>

        @if($subjects->isEmpty())
            <p class="text-gray-600">No subjects yet.</p>
        @else
            <ul class="list-disc pl-5" id="subject-list">
                @foreach($subjects as $subject)
                    <li class="mb-1" data-id="{{ $subject->id }}">{{ $subject->name }} - {{ $subject->description ?? 'No description' }}</li>
                @endforeach
            </ul>
        @endif
    </div>

    {{-- Attendance QR Scanner --}}
    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-3">Attendance Scanner</h2>
        <p class="text-gray-600 mb-2">Select a subject and scan students’ QR codes to mark attendance.</p>

        {{-- Subject Selector --}}
        <select id="subject-select" class="border rounded px-3 py-2 mb-2">
            <option value="">-- Select Subject --</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
            @endforeach
        </select>

        {{-- Camera Preview --}}
        <video id="preview" class="w-full max-w-md border rounded shadow mb-4"></video>

        {{-- Attendance Table --}}
        <table class="table-auto w-full max-w-md border border-gray-300">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-4 py-2">Student Name</th>
                    <th class="border px-4 py-2">Subject</th>
                    <th class="border px-4 py-2">Checked In At</th>
                </tr>
            </thead>
            <tbody id="attendance-list"></tbody>
        </table>
    </div>
</div>

{{-- Create Subject Modal --}}
<div id="subject-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
    <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
        <h3 class="text-xl font-semibold mb-4">Create Subject</h3>
        <form id="subject-form">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Subject Name</label>
                <input type="text" id="subject-name" required class="w-full border px-3 py-2 rounded">
            </div>
            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Description</label>
                <textarea id="subject-description" class="w-full border px-3 py-2 rounded"></textarea>
            </div>
            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-indigo-500 text-white rounded hover:bg-indigo-600">Create</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    // ----- Modal Functions -----
    function openModal() {
        document.getElementById('subject-modal').classList.remove('hidden');
        document.getElementById('subject-modal').classList.add('flex');
    }
    function closeModal() {
        document.getElementById('subject-modal').classList.remove('flex');
        document.getElementById('subject-modal').classList.add('hidden');
        document.getElementById('subject-form').reset();
    }

    // ----- Create Subject via AJAX -----
    document.getElementById('subject-form').addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('subject-name').value;
        const description = document.getElementById('subject-description').value;

        fetch('{{ route("teacher.subjects.store") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ name, description })
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                alert('Subject created!');
                closeModal();

                // Append new subject to list
                const ul = document.getElementById('subject-list');
                const li = document.createElement('li');
                li.textContent = `${data.subject.name} - ${data.subject.description || 'No description'}`;
                li.setAttribute('data-id', data.subject.id);
                ul.appendChild(li);

                // Append to dropdown
                const select = document.getElementById('subject-select');
                const option = document.createElement('option');
                option.value = data.subject.id;
                option.textContent = data.subject.name;
                select.appendChild(option);
            } else {
                alert('Error creating subject');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Error creating subject');
        });
    });

    // ----- QR Scanner -----
    const scannedStudents = {};
    const html5QrCode = new Html5Qrcode("preview");

    Html5Qrcode.getCameras().then(cameras => {
        if(cameras && cameras.length) {
            html5QrCode.start(
                { facingMode: "environment" },
                { fps: 10, qrbox: 250 },
                qrCodeMessage => {
                    const dropdown = document.getElementById('subject-select');
                    const subjectId = dropdown.value;
                    const subjectName = dropdown.options[dropdown.selectedIndex]?.text;

                    if(!subjectId) {
                        alert('Please select a subject first.');
                        return;
                    }

                    if(!scannedStudents[subjectId]) scannedStudents[subjectId] = [];

                    if(scannedStudents[subjectId].includes(qrCodeMessage)) {
                        alert(`Student ${qrCodeMessage} already checked in for ${subjectName}!`);
                        return;
                    }

                    scannedStudents[subjectId].push(qrCodeMessage);

                    const now = new Date();
                    const formattedTime = now.getFullYear() + '-' +
                                          String(now.getMonth()+1).padStart(2,'0') + '-' +
                                          String(now.getDate()).padStart(2,'0') + ' ' +
                                          String(now.getHours()).padStart(2,'0') + ':' +
                                          String(now.getMinutes()).padStart(2,'0');

                    const table = document.getElementById('attendance-list');
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="border px-4 py-2">${qrCodeMessage}</td>
                        <td class="border px-4 py-2">${subjectName}</td>
                        <td class="border px-4 py-2">${formattedTime}</td>
                    `;
                    table.prepend(row);

                    // Send to server
                    fetch(`/teacher/attendance/checkin`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ student_id: qrCodeMessage, subject_id: subjectId })
                    }).then(res => res.json())
                      .then(data => console.log(data))
                      .catch(err => console.error(err));
                },
                errorMessage => { console.warn(errorMessage); }
            );
        }
    }).catch(err => console.error(err));
</script>
@endpush
