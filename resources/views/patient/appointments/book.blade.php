@extends('layouts.app')
@section('title', 'Book Appointment')

@section('content')
<div x-data="bookingApp()" x-init="init()">

<div class="mb-6">
    <a href="{{ route('patient.doctors') }}" class="text-sm text-blue-600 hover:underline flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Doctors
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    {{-- Doctor summary --}}
    <div class="lg:col-span-1">
        <div class="card">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-14 h-14 flex-shrink-0">
                    @if($doctor->avatar_url)
                        <img src="{{ $doctor->avatar_url }}" class="w-14 h-14 rounded-2xl object-cover" alt="{{ $doctor->name }}">
                    @else
                        <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center font-bold text-blue-700 text-lg">
                            {{ strtoupper(substr($doctor->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $doctor->name }}</h3>
                    <p class="text-blue-600 text-sm">{{ $doctor->doctorProfile?->specialty }}</p>
                </div>
            </div>
            <div class="text-sm text-gray-600 space-y-2">
                <div class="flex justify-between py-1.5 border-b border-gray-100">
                    <span class="text-gray-500">Experience</span>
                    <span class="font-medium">{{ $doctor->doctorProfile?->experience_years }} yrs</span>
                </div>
                <div class="flex justify-between py-1.5">
                    <span class="text-gray-500">Fee</span>
                    <span class="font-bold text-blue-600">JD {{ $doctor->doctorProfile?->consultation_fee }}</span>
                </div>
            </div>
            @if($workingHours->count())
            <div class="mt-4 pt-4 border-t border-gray-100">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-2">Available Days</p>
                <div class="flex flex-wrap gap-1">
                    @foreach($workingHours as $wh)
                        <span class="px-2 py-1 bg-blue-50 text-blue-700 rounded-lg text-xs capitalize">{{ substr($wh->day_of_week, 0, 3) }}</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- Booking form --}}
    <div class="lg:col-span-2">
        @if($hasActiveWithDoctor)
        <div class="card flex items-start gap-3 bg-red-50 border border-red-200">
            <svg class="w-5 h-5 text-red-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="text-sm font-semibold text-red-800">You already have an upcoming appointment with Dr. {{ $doctor->name }}.</p>
                <p class="text-sm text-red-700 mt-1">You can book another appointment with this doctor once that one is completed or cancelled.</p>
                <a href="{{ route('patient.appointments') }}" class="inline-block text-sm font-medium text-red-800 underline mt-2">View / manage that appointment</a>
            </div>
        </div>
        @else
        <div class="card">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Select Date & Time</h2>

            <form id="booking-form" method="POST" action="{{ route('patient.appointments.store', $doctor) }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="form-label">Appointment Date</label>
                        <input type="date" name="appointment_date" id="appointment_date"
                               min="{{ now()->toDateString() }}"
                               value="{{ old('appointment_date') }}"
                               required class="form-input">
                    </div>
                    <div>
                        <label class="form-label">Preferred Time</label>
                        <select name="appointment_time" id="appointment_time" required class="form-select">
                            <option value="">Select a time slot</option>
                        </select>
                        <p id="no-slots" class="text-xs text-red-500 mt-1 hidden">No available slots for this day.</p>
                    </div>
                </div>
                <div>
                    <label class="form-label">Notes (optional)</label>
                    <textarea name="patient_notes" id="patient_notes" rows="3" class="form-input resize-none"
                              placeholder="Describe your symptoms or reason for visit...">{{ old('patient_notes') }}</textarea>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" @click="review()"
                            class="btn-primary flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Review & Confirm
                    </button>
                    <a href="{{ route('patient.doctors') }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>

{{-- Confirmation Modal — teleported to body to escape overflow clipping --}}
<template x-teleport="body">
    {{-- Outer: full-screen fixed layer, always block, visibility controlled by inner --}}
    <div x-show="open" x-cloak
         style="position:fixed;inset:0;z-index:9999;"
         @keydown.escape.window="open = false">

        {{-- Centering wrapper (flex is on this div, not on x-show div) --}}
        <div style="display:flex;align-items:center;justify-content:center;min-height:100%;padding:1.5rem;">

            {{-- Backdrop --}}
            <div style="position:fixed;inset:0;background:rgba(15,23,42,0.70);backdrop-filter:blur(5px);"
                 @click="open = false"></div>

            {{-- Card --}}
            <div x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 style="position:relative;z-index:10;width:100%;max-width:34rem;background:white;border-radius:1.75rem;box-shadow:0 30px 70px -10px rgba(0,0,0,0.4);overflow:hidden;">

                {{-- Top accent bar --}}
                <div style="height:5px;background:linear-gradient(to right,#1d4ed8,#60a5fa);"></div>

                {{-- Header --}}
                <div style="padding:1.75rem 1.75rem 1.25rem;display:flex;align-items:flex-start;justify-content:space-between;">
                    <div>
                        <h3 style="font-size:1.25rem;font-weight:700;color:#111827;margin:0;">Confirm Your Booking</h3>
                        <p style="font-size:0.95rem;color:#6b7280;margin-top:0.25rem;">Review your appointment details before confirming</p>
                    </div>
                    <button @click="open = false" style="color:#9ca3af;cursor:pointer;margin-left:1rem;background:none;border:none;padding:0;" onmouseover="this.style.color='#374151'" onmouseout="this.style.color='#9ca3af'">
                        <svg style="width:1.375rem;height:1.375rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Doctor row --}}
                <div style="margin:0 1.75rem 1.25rem;background:#eff6ff;border-radius:1rem;padding:1rem;display:flex;align-items:center;gap:1rem;">
                    @if($doctor->avatar_url)
                        <img src="{{ $doctor->avatar_url }}" style="width:3.5rem;height:3.5rem;border-radius:0.875rem;object-fit:cover;flex-shrink:0;" alt="{{ $doctor->name }}">
                    @else
                        <div style="width:3.5rem;height:3.5rem;background:#bfdbfe;border-radius:0.875rem;display:flex;align-items:center;justify-content:center;font-weight:700;color:#1d4ed8;font-size:1.125rem;flex-shrink:0;">
                            {{ strtoupper(substr($doctor->name, 0, 2)) }}
                        </div>
                    @endif
                    <div>
                        <p style="font-size:1.05rem;font-weight:700;color:#111827;margin:0;">{{ $doctor->name }}</p>
                        <p style="font-size:0.9rem;color:#2563eb;margin:0.15rem 0 0;">{{ $doctor->doctorProfile?->specialty }}</p>
                        @if($doctor->doctorProfile?->department)
                            <p style="font-size:0.8rem;color:#9ca3af;margin:0.1rem 0 0;">{{ $doctor->doctorProfile->department }} Department</p>
                        @endif
                    </div>
                </div>

                {{-- Details rows --}}
                <div style="margin:0 1.75rem 1.25rem;border:1px solid #f3f4f6;border-radius:1rem;overflow:hidden;">
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.875rem 1.25rem;border-bottom:1px solid #f3f4f6;background:white;">
                        <span style="display:flex;align-items:center;gap:0.5rem;font-size:0.95rem;color:#6b7280;">
                            <svg style="width:1.1rem;height:1.1rem;color:#60a5fa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Date
                        </span>
                        <span style="font-size:1rem;font-weight:600;color:#111827;" x-text="formattedDate"></span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.875rem 1.25rem;border-bottom:1px solid #f3f4f6;background:white;">
                        <span style="display:flex;align-items:center;gap:0.5rem;font-size:0.95rem;color:#6b7280;">
                            <svg style="width:1.1rem;height:1.1rem;color:#60a5fa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Time
                        </span>
                        <span style="font-size:1rem;font-weight:600;color:#111827;" x-text="formattedTime"></span>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;padding:0.875rem 1.25rem;background:white;">
                        <span style="display:flex;align-items:center;gap:0.5rem;font-size:0.95rem;color:#6b7280;">
                            <svg style="width:1.1rem;height:1.1rem;color:#60a5fa;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Consultation Fee
                        </span>
                        <span style="font-size:1.05rem;font-weight:700;color:#2563eb;">JD {{ $doctor->doctorProfile?->consultation_fee }}</span>
                    </div>
                </div>

                {{-- Notes --}}
                <template x-if="notes">
                    <div style="margin:0 1.75rem 1.25rem;background:#fffbeb;border:1px solid #fde68a;border-radius:1rem;padding:1rem;">
                        <p style="font-size:0.8rem;font-weight:700;color:#92400e;text-transform:uppercase;letter-spacing:0.05em;margin:0 0 0.4rem;">Your Notes</p>
                        <p style="font-size:0.95rem;color:#374151;line-height:1.6;margin:0;" x-text="notes"></p>
                    </div>
                </template>

                {{-- Actions --}}
                <div style="padding:0 1.75rem 1.75rem;display:flex;gap:0.75rem;">
                    <button type="button" @click="open = false"
                            style="flex:1;display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.875rem 1rem;border-radius:0.875rem;border:1.5px solid #e5e7eb;font-size:1rem;font-weight:500;color:#374151;background:white;cursor:pointer;transition:background 0.15s;"
                            onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Go Back & Edit
                    </button>
                    <button type="button" @click="confirm()"
                            style="flex:1;display:flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.875rem 1rem;border-radius:0.875rem;border:none;font-size:1rem;font-weight:700;color:white;background:#2563eb;cursor:pointer;transition:background 0.15s;box-shadow:0 4px 14px rgba(37,99,235,0.35);"
                            onmouseover="this.style.background='#1d4ed8'" onmouseout="this.style.background='#2563eb'">
                        <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Confirm Booking
                    </button>
                </div>

            </div>{{-- end card --}}
        </div>{{-- end centering wrapper --}}
    </div>
</template>

</div>{{-- end x-data --}}

@php
    $bookedSlots  = [];
    foreach ($existingAppointments as $date => $times) {
        $bookedSlots[$date] = $times;
    }
    $patientSlots = [];
    foreach ($patientBookedSlots as $date => $times) {
        $patientSlots[$date] = $times;
    }
    $monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
@endphp

<script>
    const workingHours  = @json($workingHours);
    const bookedSlots   = @json($bookedSlots);
    const patientSlots  = @json($patientSlots);
    const dayNames     = ['sunday','monday','tuesday','wednesday','thursday','friday','saturday'];
    const monthNames   = @json($monthNames);

    function bookingApp() {
        return {
            open: false,
            formattedDate: '',
            formattedTime: '',
            notes: '',

            init() {
                const dateEl = document.getElementById('appointment_date');
                if (!dateEl) return;
                dateEl.addEventListener('change', function() {
                    const dateVal   = this.value;
                    if (!dateVal) return;

                    const dayName   = dayNames[new Date(dateVal + 'T00:00:00').getDay()];
                    const wh        = workingHours[dayName];
                    const timeSelect = document.getElementById('appointment_time');
                    const noSlots   = document.getElementById('no-slots');
                    timeSelect.innerHTML = '<option value="">Select a time slot</option>';

                    if (!wh) {
                        noSlots.classList.remove('hidden');
                        noSlots.textContent = 'Doctor is not available on this day.';
                        return;
                    }

                    const booked        = bookedSlots[dateVal]  || [];
                    const myBooked      = patientSlots[dateVal] || [];
                    let slots           = generateSlots(wh.start_time, wh.end_time, 60);

                    const today = new Date();
                    const todayStr = `${today.getFullYear()}-${String(today.getMonth()+1).padStart(2,'0')}-${String(today.getDate()).padStart(2,'0')}`;
                    if (dateVal === todayStr) {
                        const cutoff = new Date(today.getTime() + 30 * 60000);
                        const cutoffHM = `${String(cutoff.getHours()).padStart(2,'0')}:${String(cutoff.getMinutes()).padStart(2,'0')}`;
                        slots = slots.filter(s => s >= cutoffHM);
                    }

                    const availableCount = slots.filter(s => !booked.includes(s) && !myBooked.includes(s)).length;

                    noSlots.classList.toggle('hidden', availableCount > 0);
                    if (availableCount === 0) noSlots.textContent = 'No available slots for this day.';

                    slots.forEach(slot => {
                        const opt            = document.createElement('option');
                        opt.value            = slot;
                        const isMyBooked     = myBooked.includes(slot);
                        const isDoctorBooked = booked.includes(slot);

                        if (isMyBooked) {
                            opt.textContent      = formatTime(slot) + ' — You have an appointment';
                            opt.disabled         = true;
                            opt.style.color      = '#dc2626';
                            opt.style.fontStyle  = 'italic';
                        } else if (isDoctorBooked) {
                            opt.textContent  = formatTime(slot) + ' — Booked';
                            opt.disabled     = true;
                            opt.style.color  = '#9ca3af';
                        } else {
                            opt.textContent = formatTime(slot);
                        }
                        timeSelect.appendChild(opt);
                    });
                });
            },

            review() {
                const dateInput  = document.getElementById('appointment_date');
                const timeSelect = document.getElementById('appointment_time');
                const notesInput = document.getElementById('patient_notes');

                if (!dateInput.value) { dateInput.reportValidity(); return; }
                if (!timeSelect.value) { timeSelect.reportValidity(); return; }

                const d = new Date(dateInput.value + 'T00:00:00');
                const dayLabel = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'][d.getDay()];
                this.formattedDate = `${dayLabel}, ${d.getDate()} ${monthNames[d.getMonth()]} ${d.getFullYear()}`;
                this.formattedTime = formatTime(timeSelect.value);
                this.notes = notesInput.value.trim();
                this.open  = true;
            },

            confirm() {
                document.getElementById('booking-form').submit();
            }
        };
    }

    function generateSlots(start, end, intervalMins) {
        const slots = [];
        let [h, m] = start.split(':').map(Number);
        const [eh, em] = end.split(':').map(Number);
        while (h < eh || (h === eh && m < em)) {
            slots.push(`${String(h).padStart(2,'0')}:${String(m).padStart(2,'0')}`);
            m += intervalMins;
            if (m >= 60) { h++; m -= 60; }
        }
        return slots;
    }

    function formatTime(time) {
        const [h, m] = time.split(':').map(Number);
        const period = h >= 12 ? 'PM' : 'AM';
        const hour   = h % 12 || 12;
        return `${hour}:${String(m).padStart(2,'0')} ${period}`;
    }
</script>
@endsection
