@extends('layouts.main')
@section('content')
<style>
    .filter-card {
        background: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 0.75rem;
    }
    .section-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #343a40;
        border-left: 4px solid #4e79a7;
        padding-left: 0.65rem;
        margin-bottom: 1rem;
    }
    .metric-card {
        border: 1px solid #e9ecef;
        border-radius: 0.75rem;
        padding: 1rem;
        background: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.03);
        height: 100%;
    }
    .chart-wrapper {
        position: relative;
        height: 220px;
        width: 100%;
    }
    .chart-wrapper-lg {
        position: relative;
        height: 260px;
        width: 100%;
    }
    .remark-card {
        border-radius: 0.5rem;
        border-left: 4px solid #ccc;
        background: #f8f9fa;
        padding: 0.75rem 1rem;
        height: 100%;
    }
    #tb_job tbody tr {
        cursor: pointer;
    }
    #tb_job tbody tr.row-selected {
        background-color: #eef4fb !important;
    }
</style>

<div class="row g-3">
    <div class="col-12">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="mdi mdi-check-all me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
            <i class="mdi mdi-block-helper me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
    </div>

    <!-- ส่วนค้นหาและตารางเลือกสูตร -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <div>
                        <h4 class="card-title mb-0 fw-bold text-dark">
                            <i class="fas fa-balance-scale me-2 text-primary"></i>เปรียบเทียบผลทดลอง
                        </h4>
                        <small class="text-muted">ติ๊กเลือกผลทดลองที่ต้องการเปรียบเทียบ (สามารถเลือกสูตรเดียวกันคนละวันได้)</small>
                    </div>
                    <a href="{{ url('/analyze-formulas') }}" class="btn btn-info text-white shadow-sm">
                        <i class="fas fa-chart-line me-1"></i> Analyze
                    </a>
                </div>

                <!-- Filter Box -->
                <form method="GET" action="{{ route('report.compareformulas') }}" class="filter-card p-3 mb-4">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold small text-secondary mb-1">สูตร</label>
                            <select class="form-select" name="formula">
                                <option value="">-- ทั้งหมด --</option>
                                @foreach ($group as $item)
                                    <option value="{{ $item->ms_formule_name }}"
                                        {{ request('formula') == $item->ms_formule_name ? 'selected' : '' }}>
                                        {{ $item->ms_formule_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold small text-secondary mb-1">ตั้งแต่วันที่</label>
                            <input class="form-control" type="date" name="date_from" value="{{ request('date_from') }}">
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold small text-secondary mb-1">ถึงวันที่</label>
                            <input class="form-control" type="date" name="date_to" value="{{ request('date_to') }}">
                        </div>

                        <div class="col-12 col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-danger flex-fill">
                                <i class="fas fa-search me-1"></i> ค้นหา
                            </button>
                            <a href="{{ route('report.compareformulas') }}" class="btn btn-outline-secondary">
                                ล้างค่า
                            </a>
                        </div>
                    </div>
                </form>

                <!-- Table -->
                <div class="table-responsive">
                    <table id="tb_job" class="table table-hover table-bordered align-middle text-center table-sm w-100">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 45px;">เลือก</th>
                                <th style="min-width: 95px;">วันที่</th>
                                <th style="min-width: 90px;">เลขที่สูตร</th>
                                <th style="min-width: 110px;">ชื่อสูตร</th>
                                <th>รายละเอียด</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hd as $item)
                            @php
                                $testDateStr = \Carbon\Carbon::parse($item->TestDate)->format('Y-m-d');
                            @endphp
                            <tr class="main-row"
                                data-testid="{{ $item->TestID }}"
                                data-testdate="{{ $testDateStr }}"
                                data-formulaname="{{ $item->FormulaName }}"
                                data-formula="{{ $item->FormulaNumber }}"
                                data-hardness="{{ $item->Hardness }}"
                                data-shearing="{{ $item->Shearing }}"
                                data-noise="{{ $item->Noise }}"
                                data-normal="{{ $item->Normal_Avg }}"
                                data-hot="{{ $item->Hot_Avg }}"
                                data-wear="{{ $item->Wear_Avg }}"
                                data-remark="{{ $item->Remarks }}">
                                <td>
                                    <input type="checkbox"
                                        class="form-check-input chkFormula"
                                        value="{{ $item->TestID }}">
                                </td>
                                <td>{{ $testDateStr }}</td>
                                <td>{{ $item->FormulaName }}</td>
                                <td class="fw-semibold">{{ $item->FormulaNumber }}</td>
                                <td class="text-start">{{ $item->chemistry_hd_note }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ส่วนสรุปผลและหมายเหตุ -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="section-title mb-0">สรุปค่าเปรียบเทียบ & หมายเหตุ</div>
                    <span id="selectedCountBadge" class="badge bg-secondary">เลือกแล้ว 0 รายการ</span>
                </div>

                <!-- หมายเหตุ -->
                <div class="mb-4">
                    <div id="remarkContainer" class="row g-2">
                        <div class="col-12">
                            <div class="text-muted text-center py-3 border rounded bg-light">
                                ยังไม่ได้เลือกสูตรเพื่อเปรียบเทียบ
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ตารางเปรียบเทียบ -->
                <div class="table-responsive">
                    <table id="tb_result" class="table table-bordered table-sm text-center align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start" style="min-width: 190px;">Metric</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr data-metric="hardness">
                                <th class="text-start bg-light">Hardness (HRB)</th>
                            </tr>
                            <tr data-metric="shearing">
                                <th class="text-start bg-light">Shearing (mm²)</th>
                            </tr>
                            <tr data-metric="noise">
                                <th class="text-start bg-light">Noise (dB)</th>
                            </tr>
                            <tr data-metric="normal">
                                <th class="text-start bg-light">Normal (µ)</th>
                            </tr>
                            <tr data-metric="hot">
                                <th class="text-start bg-light">Hot (µ)</th>
                            </tr>
                            <tr data-metric="wear">
                                <th class="text-start bg-light">Wear (10⁻⁷cm³/(N⋅m))</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- กราฟเส้น Brake Disc (vw_brakedisc_list) -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="section-title">กราฟรายละเอียด Brake Disc (Total Testing)</div>
                <div class="row g-3">
                    <div class="col-12">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Total Testing</h6>
                            <div class="chart-wrapper-lg"><canvas id="chartBdTotal"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- กราฟแท่ง Summary Metrics -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="section-title">กราฟเปรียบเทียบค่าเฉลี่ย (Summary Metrics)</div>
                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Hardness (HRB)</h6>
                            <div class="chart-wrapper"><canvas id="chartHardness"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Shearing (mm²)</h6>
                            <div class="chart-wrapper"><canvas id="chartShearing"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Noise (dB)</h6>
                            <div class="chart-wrapper"><canvas id="chartNoise"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Normal (µ)</h6>
                            <div class="chart-wrapper"><canvas id="chartNormal"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Hot (µ)</h6>
                            <div class="chart-wrapper"><canvas id="chartHot"></canvas></div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="metric-card">
                            <h6 class="fw-bold text-center text-secondary mb-2">Wear (10⁻⁷cm³/(N⋅m))</h6>
                            <div class="chart-wrapper"><canvas id="chartWear"></canvas></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- กราฟเส้น Friction -->
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="section-title">กราฟรายละเอียดความเสียดทานและอุณหภูมิ (Friction Details)</div>

                <div class="row g-3">
                    <!-- 100 & 150 -->
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU100"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU150"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC100"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC150"></canvas></div></div></div>

                    <!-- 200 & 250 -->
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU200"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU250"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC200"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC250"></canvas></div></div></div>

                    <!-- 300 & 350 -->
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU300"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartU350"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC300"></canvas></div></div></div>
                    <div class="col-12 col-md-6"><div class="metric-card"><div class="chart-wrapper"><canvas id="chartC350"></canvas></div></div></div>

                    <!-- FALL -->
                    <div class="col-12"><div class="metric-card"><div class="chart-wrapper-lg"><canvas id="chartUfall"></canvas></div></div></div>
                    <div class="col-12"><div class="metric-card"><div class="chart-wrapper-lg"><canvas id="chartCfall"></canvas></div></div></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scriptjs')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>
<script>
const palette = [
    "#4e79a7", "#f28e2b", "#e15759", "#76b7b2", "#59a14f",
    "#edc948", "#b07aa1", "#ff9da7", "#9c755f", "#bab0ac"
];

let testColors = {};
let charts = {};
let selectedOrder = [];

$(document).ready(function() {
    $('#tb_job').DataTable({
        pageLength: 30,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        order: [[1, 'desc']],
        dom: 'Bfrtip',
        buttons: ['copy', 'csv', 'excel', 'pdf', 'print']
    });

    // คลิกที่แถวเพื่อติ๊ก checkbox ได้สะดวกขึ้น
    $('#tb_job tbody').on('click', 'tr.main-row', function(e) {
        if ($(e.target).is('input[type="checkbox"], a, button, i')) return;
        const chk = $(this).find('.chkFormula');
        chk.prop('checked', !chk.prop('checked')).trigger('change');
    });
});

function getRowMeta(testID) {
    const row = $(`#tb_job tr[data-testid="${testID}"]`);
    const formula = row.data('formula') ?? '-';
    const testDate = row.data('testdate') ?? '';
    return {
        testID: String(testID),
        formula: formula,
        testDate: testDate,
        label: `${formula} (#${testID})`,
        subLabel: testDate ? `${testDate}` : '',
        hardness: parseFloat(row.data('hardness')) || 0,
        shearing: parseFloat(row.data('shearing')) || 0,
        noise: parseFloat(row.data('noise')) || 0,
        normal: parseFloat(row.data('normal')) || 0,
        hot: parseFloat(row.data('hot')) || 0,
        wear: parseFloat(row.data('wear')) || 0,
        remark: row.data('remark') || '-'
    };
}

function assignColors() {
    testColors = {};
    selectedOrder.forEach((testID, i) => {
        testColors[testID] = palette[i % palette.length];
    });
}

function getColor(testID) {
    return testColors[String(testID)] ?? "#999999";
}

function darkenColor(hex, factor) {
    let r = parseInt(hex.substring(1, 3), 16);
    let g = parseInt(hex.substring(3, 5), 16);
    let b = parseInt(hex.substring(5, 7), 16);

    r = Math.max(0, Math.floor(r * factor));
    g = Math.max(0, Math.floor(g * factor));
    b = Math.max(0, Math.floor(b * factor));

    return "#" +
        r.toString(16).padStart(2, '0') +
        g.toString(16).padStart(2, '0') +
        b.toString(16).padStart(2, '0');
}

function getSampleColor(testID, sample) {
    const base = getColor(testID);
    if (sample === "N1") return base;
    if (sample === "N2") return darkenColor(base, 0.55);
    if (sample === "N3") return darkenColor(base, 0.78);
    return base;
}

function destroyChart(canvasId) {
    if (charts[canvasId]) {
        charts[canvasId].destroy();
        delete charts[canvasId];
    }
}

function clearFrictionCharts() {
    const ids = ['100', '150', '200', '250', '300', '350', 'fall'];
    ids.forEach(id => {
        destroyChart('chartU' + id);
        destroyChart('chartC' + id);
    });
}

function clearBrakeDiscCharts() {
    destroyChart('chartBdTotal');
}

// เมื่อมีการติ๊กหรือเอาออก
$(document).on("change", ".chkFormula", async function() {
    const testID = String($(this).val());
    const row = $(this).closest("tr");

    if ($(this).is(":checked")) {
        if (!selectedOrder.includes(testID)) {
            selectedOrder.push(testID);
        }
        row.addClass("row-selected");
    } else {
        selectedOrder = selectedOrder.filter(id => id !== testID);
        row.removeClass("row-selected");
    }

    $("#selectedCountBadge").text(`เลือกแล้ว ${selectedOrder.length} รายการ`);

    assignColors();
    renderComparisonTable();
    renderRemarks();
    buildBarCharts();

    if (selectedOrder.length === 0) {
        clearFrictionCharts();
        clearBrakeDiscCharts();
        return;
    }

    await Promise.all([
        renderFrictionCharts(),
        renderBrakeDiscCharts()
    ]);
});

function renderComparisonTable() {
    $("#tb_result thead th[data-testid]").remove();
    $("#tb_result tbody td[data-testid]").remove();

    selectedOrder.forEach(testID => {
        const meta = getRowMeta(testID);
        const color = getColor(testID);

        $("#tb_result thead tr").append(`
            <th data-testid="${testID}"
                style="background:${color}; color:#fff; border-color:${color}; min-width:110px;">
                <div>${meta.formula}</div>
                <div style="font-size:0.75rem; font-weight:400; opacity:0.9;">#${meta.testID} | ${meta.subLabel}</div>
            </th>
        `);

        appendCell("hardness", testID, meta.hardness);
        appendCell("shearing", testID, meta.shearing);
        appendCell("noise", testID, meta.noise);
        appendCell("normal", testID, meta.normal);
        appendCell("hot", testID, meta.hot);
        appendCell("wear", testID, meta.wear);
    });
}

function appendCell(metric, testID, value) {
    $(`#tb_result tbody tr[data-metric="${metric}"]`).append(`
        <td data-testid="${testID}" class="fw-semibold">
            ${parseFloat(value).toFixed(2)}
        </td>
    `);
}

function renderRemarks() {
    if (selectedOrder.length === 0) {
        $("#remarkContainer").html(`
            <div class="col-12">
                <div class="text-muted text-center py-3 border rounded bg-light">
                    ยังไม่ได้เลือกสูตรเพื่อเปรียบเทียบ
                </div>
            </div>
        `);
        return;
    }

    let html = "";
    selectedOrder.forEach(testID => {
        const meta = getRowMeta(testID);
        const color = getColor(testID);
        html += `
            <div class="col-12 col-md-4">
                <div class="remark-card" style="border-left-color: ${color};">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold" style="color:${color};">${meta.formula}</span>
                        <span class="badge bg-light text-dark border">#${meta.testID} (${meta.subLabel})</span>
                    </div>
                    <div class="text-muted small">${meta.remark}</div>
                </div>
            </div>
        `;
    });

    $("#remarkContainer").html(html);
}

function buildBarCharts() {
    function getMetricDatasets(metric) {
        return selectedOrder.map(testID => {
            const meta = getRowMeta(testID);
            const color = getColor(testID);
            return {
                label: meta.label,
                data: [meta[metric]],
                backgroundColor: color,
                borderColor: color,
                borderWidth: 1,
                borderRadius: 4
            };
        });
    }

    createBarChart("chartHardness", getMetricDatasets("hardness"));
    createBarChart("chartShearing", getMetricDatasets("shearing"));
    createBarChart("chartNoise", getMetricDatasets("noise"));
    createBarChart("chartNormal", getMetricDatasets("normal"));
    createBarChart("chartHot", getMetricDatasets("hot"));
    createBarChart("chartWear", getMetricDatasets("wear"));
}

function createBarChart(canvasId, datasets) {
    destroyChart(canvasId);
    const ctx = document.getElementById(canvasId);

    charts[canvasId] = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ["Value"],
            datasets: datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                datalabels: {
                    anchor: 'center',
                    align: 'center',
                    color: '#fff',
                    font: { weight: 'bold', size: 11 },
                    formatter: val => (val !== null && !isNaN(val)) ? Number(val).toFixed(2) : ''
                }
            },
            scales: {
                y: { beginAtZero: true }
            }
        },
        plugins: [ChartDataLabels]
    });
}

async function loadFrictionChart() {
    if (selectedOrder.length === 0) return null;

    return await $.ajax({
        url: '/get-friction-chart',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            testIDs: selectedOrder
        }
    });
}

function buildDatasetsByTestID(dataObj, labelSuffix, labels) {
    const datasets = [];
    if (!dataObj) return datasets;

    selectedOrder.forEach(testID => {
        if (!dataObj[testID]) return;

        const meta = getRowMeta(testID);
        Object.keys(dataObj[testID]).forEach(sampleSet => {
            const color = getSampleColor(testID, sampleSet);
            datasets.push({
                label: `${meta.formula} (#${testID}) ${sampleSet} ${labelSuffix}`,
                data: dataObj[testID][sampleSet].map((y, i) => ({
                    x: labels[i],
                    y: y
                })),
                borderColor: color,
                backgroundColor: color,
                tension: 0.05,
                borderWidth: 1.2,
                pointRadius: 0
            });
        });
    });

    return datasets;
}

function createLineChart(canvasId, datasets, yMax, xMax = 500) {
    destroyChart(canvasId);
    const ctx = document.getElementById(canvasId);

    charts[canvasId] = new Chart(ctx, {
        type: 'line',
        data: { datasets: datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            },
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                x: {
                    type: 'linear',
                    min: 0,
                    max: xMax,
                    ticks: { stepSize: 50 }
                },
                y: {
                    min: 0,
                    max: yMax
                }
            }
        }
    });
}

async function renderFrictionCharts() {
    const res = await loadFrictionChart();
    if (!res) {
        clearFrictionCharts();
        return;
    }

    const temps = [100, 150, 200, 250, 300, 350, { key: 'Fall', id: 'fall' }];

    temps.forEach(t => {
        const key = typeof t === 'object' ? t.key : t;
        const id = typeof t === 'object' ? t.id : t;

        if (!res[key]) {
            destroyChart("chartU" + id);
            destroyChart("chartC" + id);
            return;
        }

        const labels = res[key].labels ?? [];
        const xMax = (id === 'fall') ? 750 : 500;

        createLineChart(
            "chartU" + id,
            buildDatasetsByTestID(res[key].u, `${key}°C (u)`, labels),
            0.8,
            xMax
        );

        createLineChart(
            "chartC" + id,
            buildDatasetsByTestID(res[key].c, `${key}°C (c)`, labels),
            400,
            xMax
        );
    });
}

async function loadBrakeDiscChart() {
    if (selectedOrder.length === 0) return null;

    return await $.ajax({
        url: '{{ route("report.brakedisc.chart") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            testIDs: selectedOrder
        }
    });
}

function buildBrakeDiscDatasets(resObj, metricKey, titleLabel) {
    if (!resObj) return { labels: [], datasets: [] };

    const labels = [];
    const values = [];

    selectedOrder.forEach(testID => {
        const item = resObj[testID] || resObj[String(testID)];
        if (!item) return;

        const meta = getRowMeta(testID);
        const vals = item[metricKey] || [];
        const calIds = item.labels || [];

        vals.forEach((y, idx) => {
            const xLabel = vals.length > 1
                ? `${meta.formula} (#${testID}) [${calIds[idx] ?? (idx + 1)}]`
                : `${meta.formula} (#${testID})`;
            labels.push(xLabel);
            values.push(y);
        });
    });

    return {
        labels: labels,
        datasets: [{
            label: titleLabel,
            data: values,
            borderColor: '#4e79a7',
            backgroundColor: '#4e79a7',
            tension: 0.1,
            borderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            fill: false
        }]
    };
}

function createBrakeDiscLineChart(canvasId, chartData) {
    destroyChart(canvasId);
    const ctx = document.getElementById(canvasId);

    charts[canvasId] = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.labels,
            datasets: chartData.datasets
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    top: 25
                }
            },
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    offset: 4,
                    color: '#343a40',
                    font: {
                        weight: 'bold',
                        size: 11
                    },
                    formatter: function(value) {
                        return (value !== null && !isNaN(value)) ? Number(value).toFixed(2) : '';
                    }
                }
            },
            scales: {
                x: {
                    type: 'category',
                    title: {
                        display: true,
                        text: 'Formula (TestID)'
                    }
                },
                y: {
                    beginAtZero: true,
                    grace: '15%'
                }
            }
        },
        plugins: [ChartDataLabels]
    });
}

async function renderBrakeDiscCharts() {
    const res = await loadBrakeDiscChart();
    if (!res) {
        clearBrakeDiscCharts();
        return;
    }

    createBrakeDiscLineChart('chartBdTotal', buildBrakeDiscDatasets(res, 'total_testing', 'Total Testing'));
}
</script>
@endpush