@extends('components.layout')

@section('content')
<div class="min-h-screen flex justify-center items-start pt-10">
    <div class="container max-w-3xl mx-auto p-6 bg-white shadow rounded-lg">

        {{-- Welcome --}}
        <h1 class="text-3xl font-bold mb-6">
            Welcome, {{ $teacher->fullname ?? 'Teacher' }}!
        </h1>

        {{-- Subjects --}}
        <div class="mb-8">
            <div class="flex justify-between items-center mb-3">
                <h2 class="text-xl font-semibold">Your Subjects</h2>
                <button type="button" onclick="openModal('create')" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-600">
                    Add a Subject
                </button>
            </div>

            @if($subjects->isEmpty())
                <p class="text-gray-600">No subjects yet.</p>
            @else
                <ul class="list-disc pl-5" id="subject-list">
                    @foreach($subjects as $subject)
                        <li class="mb-1 flex justify-between items-center" data-id="{{ $subject->id }}">
                            <span>{{ $subject->name }} - {{ $subject->description ?? 'No description' }}</span>
                            <div class="flex gap-2">
                                <button onclick="openModal('edit', {{ $subject->id }}, '{{ addslashes($subject->name) }}', '{{ addslashes($subject->description) }}')" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Edit</button>
                                <button onclick="deleteSubject({{ $subject->id }})" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        {{-- Attendance QR Scanner (unchanged) --}}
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
            <div id="preview" class="w-full max-w-md border rounded shadow mb-4"></div>
            
            <button
            onclick="downloadAttendance()"
            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 ml-2">
            Download Excel
        </button>
        
            {{-- Attendance Table --}}
            <table class="table-auto w-full max-w-md border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">Student Name / ID</th>
                        <th class="border px-4 py-2">Subject</th>
                        <th class="border px-4 py-2">Checked In At</th>
                    </tr>
                </thead>
                <tbody id="attendance-list"></tbody>
            </table>


    {{-- Subject Modal --}}
    <div id="subject-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden justify-center items-center z-50">
        <div class="bg-white rounded-lg w-full max-w-md p-6 relative">
            <h3 class="text-xl font-semibold mb-4" id="modal-title">Create Subject</h3>
            <form id="subject-form" action="javascript:void(0)">
                @csrf
                <input type="hidden" id="subject-id">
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
                    <button type="submit" class="px-4 py-2 bg-indigo-500 text-white rounded hover:bg-indigo-600" id="modal-submit">Create</button>
                </div>
            </form>
        </div>
    </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
const html5QrCode = new Html5Qrcode("preview");
const scannedStudents = {}; // Track checked-in students per subject

function openModal(action, id = '', name = '', description = '') {
    currentAction = action;
    document.getElementById('subject-modal').classList.remove('hidden');
    document.getElementById('subject-modal').classList.add('flex');
    document.getElementById('subject-id').value = id;
    document.getElementById('subject-name').value = name;
    document.getElementById('subject-description').value = description;
    document.getElementById('modal-title').textContent = action === 'edit' ? 'Edit Subject' : 'Create Subject';
    document.getElementById('modal-submit').textContent = action === 'edit' ? 'Update' : 'Create';
}

function closeModal() {
    document.getElementById('subject-modal').classList.remove('flex');
    document.getElementById('subject-modal').classList.add('hidden');
    document.getElementById('subject-form').reset();
}

// ----- QR Scanner Setup -----
let lastScanTime = 0; // To prevent multiple triggers per second
function handleScan(qrCodeMessage) {
    const now = Date.now();
    if (now - lastScanTime < 1000) return; // ignore if <1s since last scan
    lastScanTime = now;

    qrCodeMessage = qrCodeMessage.trim();
    const dropdown = document.getElementById('subject-select');
    const subjectId = dropdown.value;
    const subjectName = dropdown.options[dropdown.selectedIndex]?.text;

    if (!subjectId) {
        alert("Please select a subject first.");
        return;
    }

    if (!scannedStudents[subjectId]) scannedStudents[subjectId] = [];
    if (scannedStudents[subjectId].includes(qrCodeMessage)) {
        alert(`Student ${qrCodeMessage} already checked in for ${subjectName}!`);
        return;
    }

    // Send POST request to Laravel route
    fetch(`/teacher/attendance/checkin`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}",
            "Content-Type": "application/json"
        },
        credentials: "same-origin",
        body: JSON.stringify({ student_id: qrCodeMessage, subject_id: subjectId })
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            scannedStudents[subjectId].push(qrCodeMessage);

            // Add row to attendance table
            const table = document.getElementById('attendance-list');
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td class="border px-4 py-2">${qrCodeMessage}</td>
                <td class="border px-4 py-2">${subjectName}</td>
                <td class="border px-4 py-2">${new Date().toLocaleString()}</td>
            `;
            table.appendChild(tr);
        } else {
            console.error('Failed to save attendance', data);
            alert('Failed to save attendance: ' + (data.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('An error occurred while saving attendance.');
    });
}

// ----- Initialize QR camera -----
document.addEventListener('DOMContentLoaded', () => {
    Html5Qrcode.getCameras().then(cameras => {
        if(cameras && cameras.length) {
            html5QrCode.start(
                cameras[0].id,
                { fps: 10, qrbox: 250 },
                handleScan,
                errorMessage => console.warn(errorMessage)
            ).catch(err => console.error("Failed to start camera:", err));
        } else {
            alert("No cameras found");
        }
    }).catch(err => console.error(err));

    const subjectSelect = document.getElementById('subject-select');
    subjectSelect.addEventListener('change', () => loadAttendance(subjectSelect.value));
});

// ----- Load attendance from DB -----
function loadAttendance(subjectId) {
    if(!subjectId) {
        document.getElementById('attendance-list').innerHTML = "";
        return;
    }

    fetch(`/teacher/attendance/${subjectId}`)
        .then(res => res.json())
        .then(data => {
            const table = document.getElementById('attendance-list');
            table.innerHTML = "";
            scannedStudents[subjectId] = [];

            data.forEach(row => {
                scannedStudents[subjectId].push(row.student_id);
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td class="border px-4 py-2">${row.student_name || row.student_id}</td>
                    <td class="border px-4 py-2">${document.getElementById('subject-select').selectedOptions[0].text}</td>
                    <td class="border px-4 py-2">${row.checked_in_at}</td>
                `;
                table.appendChild(tr);
            });
        });
}
</script>


@endpush

