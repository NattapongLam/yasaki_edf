@extends('layouts.main')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/main.min.css">
@endpush

@section('content')
<div class="container-fluid">
    <h4 class="mb-3">📅 Calibration Calendar</h4>
    <div id="calendar"></div>
</div>
@endsection

@push('scriptjs')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let calendarEl = document.getElementById('calendar');
    let isAlertShown = false;

    function showCalibrationAlert(events) {
        if (isAlertShown || !events.length) return;

        let overdueList = [];
        let nearDueList = [];
        let advanceList = [];

        events.forEach(event => {
            let status = Number(event.extendedProps?.status);
            let diffDays = Number(event.extendedProps?.diff_days);
            let dateText = event.extendedProps?.date_text ?? event.startStr;

            if (Number.isNaN(diffDays)) return;

            if (status === 0) {
                if (diffDays < 0) {
                    overdueList.push(`<li><b>${event.title}</b> (วันที่ ${dateText} - เลยกำหนด ${Math.abs(diffDays)} วัน)</li>`);
                } else if (diffDays <= 30) {
                    nearDueList.push(`<li><b>${event.title}</b> (วันที่ ${dateText} - เหลือ ${diffDays} วัน)</li>`);
                } else {
                    advanceList.push(`<li><b>${event.title}</b> (วันที่ ${dateText} - เหลือ ${diffDays} วัน)</li>`);
                }
            }
        });

        let alertHtml = '<div style="text-align: left; max-height: 350px; overflow-y: auto; font-size: 14px;">';
        let hasAlert = false;

        if (overdueList.length > 0) {
            hasAlert = true;
            alertHtml += `<h6 class="text-danger fw-bold mt-2">⛔ เลยกำหนดแล้ว : ${overdueList.length} รายการ</h6>`;
            alertHtml += `<ul class="mb-3">${overdueList.join('')}</ul>`;
        }

        if (nearDueList.length > 0) {
            hasAlert = true;
            alertHtml += `<h6 class="text-warning text-dark fw-bold mt-2">⚠️ ใกล้ถึงกำหนด (ภายใน 30 วัน) : ${nearDueList.length} รายการ</h6>`;
            alertHtml += `<ul class="mb-3">${nearDueList.join('')}</ul>`;
        }

        if (advanceList.length > 0) {
            hasAlert = true;
            alertHtml += `<h6 class="text-primary fw-bold mt-2">🔔 แจ้งเตือนล่วงหน้า (เกิน 30 วัน) : ${advanceList.length} รายการ</h6>`;
            alertHtml += `<ul>${advanceList.join('')}</ul>`;
        }

        alertHtml += '</div>';

        if (!hasAlert) return;

        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 (Swal) is not loaded.');
            return;
        }

        isAlertShown = true;
        Swal.fire({
            title: 'แจ้งเตือนแผนการสอบเทียบ',
            html: alertHtml,
            icon: 'warning',
            width: '650px',
            confirmButtonText: 'รับทราบ',
            confirmButtonColor: '#0d6efd'
        });
    }

    let calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 650,
        locale: 'th',

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },

        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('{{ url("/calibration/calendar") }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('HTTP status ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Calendar events loaded:', data);
                successCallback(data);
                showCalibrationAlert(calendar.getEvents());
            })
            .catch(error => {
                console.error('Failed to load calibration calendar:', error);
                if (typeof failureCallback === 'function') {
                    failureCallback(error);
                }
            });
        },

        eventDidMount(info) {
            let status = Number(info.event.extendedProps?.status);
            if (status === 0) info.el.style.backgroundColor = '#dc3545';
            if (status === 1) info.el.style.backgroundColor = '#198754';
        },

        eventClick(info) {
            info.jsEvent.preventDefault();
            let id = info.event.id;
            window.location.href = '{{ url("/calibrationplans") }}/' + id;
        }
    });

    calendar.render();
});
</script>
@endpush