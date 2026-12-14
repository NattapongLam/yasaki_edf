@extends('layouts.main')

@section('content')
<div class="container-fluid">

    {{-- หัวรายงานที่แสดงเฉพาะตอนพิมพ์ (Print Only) --}}
    <div class="print-only-header mb-3 pb-2 border-bottom">
        <div class="d-flex justify-content-between align-items-end">
            <div>
                <h4 class="fw-bold text-dark mb-1">รายงานผลการตรวจสอบสูตรเคมี: {{ $formulaNumber }}</h4>
                <p class="text-muted mb-0" style="font-size: 11px;">แสดงประวัติและกราฟแนวโน้มผลการทดสอบทั้งหมด</p>
            </div>
            <div class="text-end" style="font-size: 11px;">
                <div>วันที่พิมพ์รายงาน: {{ now()->format('d/m/Y H:i') }}</div>
            </div>
        </div>
    </div>

    {{-- Header Title --}}
    <div class="card border-0 shadow-lg rounded-4 mb-4 main-report-card">
        <div class="card-header bg-white border-0 pt-4 pb-0 no-print">
            <div class="d-flex justify-content-between align-items-center flex-wrap g-2">
                <div>
                    <h2 class="fw-bold text-primary mb-1">
                        ตรวจสอบข้อมูลสูตรเคมี: <span class="text-dark">{{ $formulaNumber }}</span>
                    </h2>
                    <p class="text-muted mb-0">
                        แสดงประวัติและกราฟแนวโน้มผลการทดสอบทั้งหมด (พร้อมแสดงตัวเลขบนจุดกราฟ) จากตาราง TestHeaders
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" onclick="printReport()" class="btn btn-primary rounded-3">
                        <i class="mdi mdi-printer me-1"></i> พิมพ์รายงาน
                    </button>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary rounded-3">
                        <i class="mdi mdi-arrow-left me-1"></i> ย้อนกลับ
                    </a>
                </div>
            </div>
        </div>

        <div class="card-body pt-4">

            {{-- Charts Section: Group 1 & 2 รวมในแถวเดียวกันเพื่อให้ลบการ์ดแล้วขยับขึ้นต่อเนื่อง --}}
            <div class="row mb-3 g-3 flex-container" id="mainChartsRow">
                <!-- Hardness Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHardness" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Hardness (HRB)</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseHardness" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseHardness">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="hardnessLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Noise Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNoise" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Noise (dB)</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseNoise" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseNoise">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="noiseLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shearing Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseShearing" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Shearing (mm²)</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseShearing" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-dark p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseShearing">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="shearingLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Normal_Avg Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-info text-dark d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNormal" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Normal</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseNormal" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-dark p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseNormal">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="normalAvgLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hot_Avg Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseHot" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Hot</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseHot" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseHot">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="hotAvgLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wear_Avg Chart -->
                <div class="col-md-4 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseWear" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-line me-1"></i> กราฟ Wear</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseWear" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseWear">
                            <div class="card-body">
                                <div class="chart-container-sm" style="height: 300px;">
                                    <canvas id="wearAvgLineChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Section: Group 3 (Monthly Temperature Friction AVG Chart - ปีปัจจุบัน) --}}
            <div class="row g-3 flex-container">
                <div class="col-md-12 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4 h-100">
                        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMonthly" aria-expanded="true">
                                <h6 class="mb-0 fw-bold"><i class="mdi mdi-chart-timeline-variant me-1"></i> กราฟค่าเฉลี่ย Friction รายเดือน (แกนX: อุณหภูมิ / เส้น: เดือน) ประจำปี {{ date('Y') }}</h6>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseMonthly" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseMonthly">
                            <div class="card-body">
                                <div class="chart-container-lg" style="height: 380px;">
                                    <canvas id="monthlyTemperatureChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Test Headers Data Table Section --}}
            <div class="row g-3 flex-container">
                <div class="col-md-12 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTableHistory" aria-expanded="true">
                                <h5 class="mb-0 fw-bold">
                                    <i class="mdi mdi-table me-2"></i> ประวัติการทดสอบทั้งหมดของสูตร {{ $formulaNumber }}
                                </h5>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseTableHistory" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseTableHistory">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle table-sm-custom text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>วันที่ทดสอบ</th>
                                                <th>Hardness</th>
                                                <th>Noise</th>
                                                <th>Shearing</th>
                                                <th>Normal</th>
                                                <th>Hot</th>
                                                <th>Wear</th>
                                                <th>หมายเหตุ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($tests as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->TestDate ? \Carbon\Carbon::parse($item->TestDate)->format('d/m/Y') : '-' }}</td>
                                                    <td>{{ number_format((float)($item->Hardness ?? 0), 2) }}</td>
                                                    <td>{{ number_format((float)($item->Noise ?? 0), 2) }}</td>
                                                    <td>{{ number_format((float)($item->Shearing ?? 0), 2) }}</td>
                                                    <td class="fw-bold text-info">{{ $item->Normal_Avg !== null ? number_format((float)$item->Normal_Avg, 4) : '-' }}</td>
                                                    <td class="fw-bold text-danger">{{ $item->Hot_Avg !== null ? number_format((float)$item->Hot_Avg, 4) : '-' }}</td>
                                                    <td class="fw-bold text-secondary">{{ $item->Wear_Avg !== null ? number_format((float)$item->Wear_Avg, 4) : '-' }}</td>
                                                    <td class="text-start">{{ $item->Remarks ?? '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center text-muted py-4">ไม่พบข้อมูลประวัติการทดสอบสำหรับ FormulaNumber นี้</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TestFrictions Combined Charts Section (แสดงเฉพาะ TestID ที่มีข้อมูล) --}}
            <div class="row g-3 flex-container">
                <div class="col-md-12 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFrictionAll" aria-expanded="true">
                                <h5 class="mb-0 fw-bold">
                                    <i class="mdi mdi-chart-multiline me-2"></i> กราฟรวมค่า Friction (100°C ถึง Fall) แยกตามแต่ละ TestID
                                </h5>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseFrictionAll" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseFrictionAll">
                            <div class="card-body">
                                @php $hasAnyFrictionChart = false; @endphp

                                <div class="row g-3" id="frictionChartsRow">
                                @foreach($tests as $index => $item)
                                    @php 
                                        $cleanId = preg_replace('/[^a-zA-Z0-9]/', '_', $item->TestID); 
                                        $testFrictions = $frictionsByTest[$item->TestID] ?? ['n1' => [], 'n2' => [], 'n3' => []];
                                        $hasData = !empty($testFrictions['n1']) || !empty($testFrictions['n2']) || !empty($testFrictions['n3']);
                                    @endphp

                                    @if($hasData)
                                        @php $hasAnyFrictionChart = true; @endphp
                                        <div class="col-md-12 card-wrapper mb-3">
                                            <div class="card border shadow-sm rounded-4 p-3 h-100">
                                                <div class="d-flex justify-content-between align-items-center mb-2">
                                                    <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTest-{{ $cleanId }}" aria-expanded="true">
                                                        <h5 class="fw-bold text-dark mb-0">
                                                            <i class="mdi mdi-identifier text-primary"></i> TestID: {{ $item->TestID }} 
                                                            <span class="text-muted fs-6 ms-2">(วันที่: {{ $item->TestDate ? \Carbon\Carbon::parse($item->TestDate)->format('d/m/Y') : '-' }})</span>
                                                        </h5>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2 no-print">
                                                        <i class="mdi mdi-chevron-down fs-5 text-muted" data-bs-toggle="collapse" data-bs-target="#collapseTest-{{ $cleanId }}" style="cursor: pointer;"></i>
                                                        <button type="button" class="btn btn-sm text-secondary p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                                            <i class="mdi mdi-close fs-5"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <div class="collapse show" id="collapseTest-{{ $cleanId }}">
                                                    <div class="chart-container-md" style="height: 320px;">
                                                        <canvas id="chartCombined-{{ $cleanId }}"></canvas>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                                </div>

                                @if(!$hasAnyFrictionChart)
                                    <div class="text-center text-muted py-4">ไม่พบข้อมูล TestFrictions สำหรับแสดงกราฟในทุก TestID</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Density Workpiece Table Section --}}
            <div class="row g-3 flex-container">
                <div class="col-md-12 card-wrapper mb-4">
                    <div class="card border-0 shadow rounded-4">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseDensityTable" aria-expanded="true">
                                <h5 class="mb-0 fw-bold">
                                    <i class="mdi mdi-table me-2"></i> ความหนาแน่นของชิ้นงาน {{ $formulaNumber }}
                                </h5>
                            </div>
                            <div class="d-flex align-items-center gap-2 no-print">
                                <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseDensityTable" style="cursor: pointer;"></i>
                                <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                    <i class="mdi mdi-close fs-5"></i>
                                </button>
                            </div>
                        </div>
                        <div class="collapse show" id="collapseDensityTable">
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle table-sm-custom text-center">
                                        <thead class="table-light">
                                            <tr>
                                                <th>#</th>
                                                <th>วันที่</th>
                                                <th>แม่พิมพ์</th>
                                                <th>สินค้า</th>
                                                <th>Area(cm²)</th>
                                                <th>Pressure</th>
                                                <th>Temp</th>
                                                <th>Density(Target)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($densitys as $index => $item)
                                                <tr>
                                                    <td>{{ $index + 1 }}</td>
                                                    <td>{{ $item->density_workpiece_hds_date ? \Carbon\Carbon::parse($item->density_workpiece_hds_date)->format('d/m/Y') : '-' }}</td>
                                                    <td>{{ $item->mlod_name }} ({{$item->mlod_code}})</td>
                                                    <td>{{ $item->product_name }} ({{$item->product_code}})</td>
                                                    <td>{{ number_format((float)($item->mlod_area ?? 0), 2) }}</td>
                                                    <td class="fw-bold text-info">{{ $item->mlod_pressure !== null ? number_format((float)$item->mlod_pressure, 2) : '-' }}</td>
                                                    <td class="fw-bold text-danger">{{ $item->chemical_temp }}</td>
                                                    <td class="fw-bold text-secondary">{{ $item->total_density !== null ? number_format((float)$item->total_density, 2) : '-' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="8" class="text-center text-muted py-4">ไม่พบข้อมูลความหนาแน่นสำหรับ FormulaNumber นี้</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Charts Section: Density & %Porosity (แยกตาม Mold Code และ Product Code) --}}
            <div class="row g-3 flex-container" id="moldChartsRow">
                @foreach($chartsPerMold as $groupKey => $data)
                    @php 
                        $safeId = preg_replace('/[^A-Za-z0-9]/', '_', $groupKey); 
                    @endphp
                    
                    <div class="col-md-12 mb-4 card-wrapper mold-card-wrapper">           
                        <div class="card border shadow-sm h-100">
                            <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center flex-grow-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMold_{{ $safeId }}" aria-expanded="true">
                                    <h5 class="mb-0 fw-bold">
                                        <i class="mdi mdi-chart-multiline me-2"></i> รหัสแม่พิมพ์: {{ $data['mold_code'] }} <span class="fs-6 fw-normal text-light">({{ $data['product_code'] }})</span>
                                    </h5>
                                </div>
                                <div class="d-flex align-items-center gap-2 no-print">
                                    <i class="mdi mdi-chevron-down fs-5" data-bs-toggle="collapse" data-bs-target="#collapseMold_{{ $safeId }}" style="cursor: pointer;"></i>
                                    <button type="button" class="btn btn-sm text-white p-0 btn-remove-card" title="ลบการ์ดนี้" onclick="removeCard(event, this);">
                                        <i class="mdi mdi-close fs-5"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="collapse show" id="collapseMold_{{ $safeId }}">
                                <div class="card-body">
                                    <!-- กราฟ Density -->
                                    <div class="mb-3 mold-subchart">
                                        <h6 class="fw-bold text-secondary mb-2">เปรียบเทียบ Density กับ Target</h6>
                                        <div class="chart-container-mold" style="height: 270px;">
                                            <canvas id="densityChart_{{ $safeId }}"></canvas>
                                        </div>
                                    </div>
                                    
                                    <hr class="my-2">

                                    <!-- กราฟ %Porosity -->
                                    <div class="mold-subchart">
                                        <h6 class="fw-bold text-secondary mb-2">แนวโน้ม %Porosity</h6>
                                        <div class="chart-container-mold" style="height: 270px;">
                                            <canvas id="porosityChart_{{ $safeId }}"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</div>
@endsection

@push('scriptjs')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
<script>
const chartInstances = [];

function registerChart(chart) {
    if (chart) chartInstances.push(chart);
    return chart;
}

function refreshAllCharts(mode = 'none') {
    document.querySelectorAll('.collapse').forEach(el => {
        el.classList.add('show');
        el.style.display = 'block';
        el.style.height = 'auto';
        el.style.visibility = 'visible';
    });

    if (window.Chart && Chart.instances) {
        Object.values(Chart.instances).forEach(chart => {
            chart.options.animation = false;
            chart.resize();
            chart.update(mode);
        });
    }
}

// ฟังก์ชันจัดเรียงคอลัมน์ใหม่และปรับขนาดกราฟเมื่อมีการลบการ์ด
function reflowCards(parentRow) {
    if (!parentRow || parentRow.length === 0) return;

    let remainingCards = parentRow.children('.card-wrapper');

    if (parentRow.attr('id') === 'mainChartsRow') {
        remainingCards.removeClass('col-md-4 col-md-6 col-md-12');
        if (remainingCards.length === 1) {
            remainingCards.addClass('col-md-12');
        } else if (remainingCards.length === 2 || remainingCards.length === 4) {
            remainingCards.addClass('col-md-6');
        } else {
            remainingCards.addClass('col-md-4');
        }
    } else if (remainingCards.length === 2) {
        remainingCards.removeClass('col-md-4 col-md-12').addClass('col-md-6');
    } else if (remainingCards.length === 1) {
        remainingCards.removeClass('col-md-4 col-md-6').addClass('col-md-12');
    }

    refreshAllCharts('none');
}

// ฟังก์ชันสำหรับลบการ์ดพร้อมยืนยันด้วย SweetAlert2
function removeCard(event, button) {
    event.stopPropagation();
    event.preventDefault();

    Swal.fire({
        title: 'ยืนยันการลบการ์ด?',
        text: "คุณต้องการลบการ์ดนี้ออกจากหน้าจอและฟอร์มปริ้นใช่หรือไม่",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'ใช่, ลบออก',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            let wrapper = $(button).closest('.card-wrapper');
            let parentRow = wrapper.parent().closest('.row');

            wrapper.fadeOut(200, function() {
                $(this).remove();
                reflowCards(parentRow);
            });
        }
    });
}

// ฟังก์ชันสั่งพิมพ์รายงาน
function printReport() {
    refreshAllCharts('none');
    window.print();
}

window.addEventListener('beforeprint', function() {
    refreshAllCharts('none');
});

window.addEventListener('afterprint', function() {
    refreshAllCharts('none');
});

if (window.matchMedia) {
    const printMediaQuery = window.matchMedia('print');
    if (printMediaQuery.addEventListener) {
        printMediaQuery.addEventListener('change', function(e) {
            if (e.matches) {
                refreshAllCharts('none');
            }
        });
    }
}

// Custom Plugin แสดงตัวเลขครบทุกจุด โดยขยับระดับแนวตั้งเมื่อป้ายชนกัน
const valueLabelsPlugin = {
    id: 'valueLabelsPlugin',
    afterDatasetsDraw(chart) {
        const { ctx, chartArea } = chart;
        if (!chartArea) return;

        const isPrinting = window.matchMedia && window.matchMedia('print').matches;
        const multiDataset = chart.data.datasets.length > 1;
        const fontSize = isPrinting ? (multiDataset ? 6.5 : 7.5) : (multiDataset ? 8.5 : 10);
        const stepY = fontSize + 3;

        ctx.save();
        ctx.font = `bold ${fontSize}px sans-serif`;
        ctx.textAlign = 'center';
        ctx.textBaseline = 'bottom';

        const placedBoxes = [];

        chart.data.datasets.forEach((dataset, datasetIndex) => {
            const meta = chart.getDatasetMeta(datasetIndex);
            if (!meta || meta.hidden) return;

            const strokeColor = Array.isArray(dataset.borderColor)
                ? (dataset.borderColor[0] || '#222222')
                : (dataset.borderColor || '#222222');

            meta.data.forEach((element, index) => {
                let rawVal = dataset.data[index];
                if (rawVal === null || rawVal === undefined || rawVal === '' || isNaN(Number(rawVal))) return;

                let text = Number(rawVal).toFixed(2);
                let position = element.tooltipPosition();
                let textWidth = ctx.measureText(text).width;

                let x = Math.min(
                    Math.max(position.x, chartArea.left + textWidth / 2 + 2),
                    chartArea.right - textWidth / 2 - 2
                );

                let y = position.y - 5 - (multiDataset ? (datasetIndex % 3) * 4 : 0);
                y = Math.min(Math.max(y, chartArea.top + fontSize + 1), chartArea.bottom - 2);

                let attempts = 0;
                while (attempts < 10) {
                    let box = {
                        left: x - textWidth / 2 - 1.5,
                        right: x + textWidth / 2 + 1.5,
                        top: y - fontSize,
                        bottom: y + 1
                    };

                    let hit = placedBoxes.some(b =>
                        !(box.right < b.left || box.left > b.right || box.bottom < b.top || box.top > b.bottom)
                    );

                    if (!hit) break;

                    let candidateUp = y - stepY;
                    if (candidateUp >= chartArea.top + fontSize + 1) {
                        y = candidateUp;
                    } else {
                        y = Math.min(y + stepY + fontSize, chartArea.bottom - 1);
                    }
                    attempts++;
                }

                placedBoxes.push({
                    left: x - textWidth / 2 - 1.5,
                    right: x + textWidth / 2 + 1.5,
                    top: y - fontSize,
                    bottom: y + 1
                });

                ctx.fillStyle = isPrinting && multiDataset ? '#1f2937' : (multiDataset ? strokeColor : '#222222');
                ctx.fillText(text, x, y);
            });
        });

        ctx.restore();
    }
};

// ฟังก์ชันสร้างกราฟ Friction รวมเฉพาะ N1, N2, N3 พร้อมตั้งค่าสเกล Y (0.00 - 0.70)
function renderCombinedFrictionChart(frictions, cleanId) {
    if (!frictions) return;
    let n1 = frictions.n1 ?? [], n2 = frictions.n2 ?? [], n3 = frictions.n3 ?? [];

    let temperatureLabels = ['100°C', '150°C', '200°C', '250°C', '300°C', '350°C', 'Fall'];
    let fields = ['Friction100_u', 'Friction150_u', 'Friction200_u', 'Friction250_u', 'Friction300_u', 'Friction350_u', 'FrictionFall_u'];

    function getTemperatureData(rows) {
        return fields.map(field => {
            if (!rows || rows.length === 0) return null;
            let sum = rows.reduce((acc, row) => acc + parseFloat(row[field] ?? 0), 0);
            return sum / rows.length;
        });
    }

    let dataN1 = getTemperatureData(n1);
    let dataN2 = getTemperatureData(n2);
    let dataN3 = getTemperatureData(n3);

    let ctx = document.getElementById(`chartCombined-${cleanId}`);
    if (!ctx) return;

    registerChart(new Chart(ctx.getContext('2d'), {
        type: 'line',
        data: {
            labels: temperatureLabels,
            datasets: [
                { label: 'N1 (u)', data: dataN1, borderColor: '#1f77b4', backgroundColor: 'rgba(31, 119, 180, 0.1)', borderWidth: 1.5, tension: 0.1 },
                { label: 'N2 (u)', data: dataN2, borderColor: '#2ca02c', backgroundColor: 'rgba(44, 160, 44, 0.1)', borderWidth: 1.5, tension: 0.1 },
                { label: 'N3 (u)', data: dataN3, borderColor: '#9467bd', backgroundColor: 'rgba(148, 103, 189, 0.1)', borderWidth: 1.5, tension: 0.1 }
            ]
        },
        options: {
            animation: false,
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { right: 18, top: 16 } },
            plugins: { 
                legend: { display: true, position: 'top' },
                title: { display: true, text: 'แนวโน้มค่า Friction (u) เปรียบเทียบตามอุณหภูมิ' }
            },
            scales: { 
                y: { 
                    min: 0.00,          
                    max: 0.70,          
                    ticks: {
                        stepSize: 0.10,  
                        callback: function(value) {
                            return Number(value).toFixed(2); 
                        }
                    }
                } 
            }
        },
        plugins: [valueLabelsPlugin]
    }));
}

document.addEventListener("DOMContentLoaded", function () {
    let testData = @json($tests ?? []);
    let frictionsByTest = @json($frictionsByTest ?? []);

    const commonLineOptions = {
        animation: false,
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: { right: 18, top: 16 } },
        plugins: { legend: { display: true, position: 'top' } },
        scales: { y: { beginAtZero: false, grace: '14%' } }
    };

    if (testData && testData.length > 0) {
        let labels = testData.map(item => {
            if (!item.TestDate) return '-';
            let date = new Date(item.TestDate);
            return date.toLocaleDateString('th-TH', { day: '2-digit', month: '2-digit', year: 'numeric' });
        });

        // 1. Hardness Chart
        registerChart(new Chart(document.getElementById('hardnessLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Hardness (Avg)', data: testData.map(i => parseFloat(i.Hardness || 0)), borderColor: '#0d6efd', backgroundColor: 'rgba(13, 110, 253, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));

        // 2. Noise Chart
        registerChart(new Chart(document.getElementById('noiseLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Noise (Avg)', data: testData.map(i => parseFloat(i.Noise || 0)), borderColor: '#198754', backgroundColor: 'rgba(25, 135, 84, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));

        // 3. Shearing Chart
        registerChart(new Chart(document.getElementById('shearingLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Shearing (Avg)', data: testData.map(i => parseFloat(i.Shearing || 0)), borderColor: '#ffc107', backgroundColor: 'rgba(255, 193, 7, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));

        // 4. Normal_Avg Chart
        registerChart(new Chart(document.getElementById('normalAvgLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Normal (Avg)', data: testData.map(i => parseFloat(i.Normal_Avg || 0)), borderColor: '#0dcaf0', backgroundColor: 'rgba(13, 202, 240, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));

        // 5. Hot_Avg Chart
        registerChart(new Chart(document.getElementById('hotAvgLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Hot (Avg)', data: testData.map(i => parseFloat(i.Hot_Avg || 0)), borderColor: '#dc3545', backgroundColor: 'rgba(220, 53, 69, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));

        // 6. Wear_Avg Chart
        registerChart(new Chart(document.getElementById('wearAvgLineChart').getContext('2d'), {
            type: 'line',
            data: { labels: labels, datasets: [{ label: 'Wear (Avg)', data: testData.map(i => parseFloat(i.Wear_Avg || 0)), borderColor: '#6c757d', backgroundColor: 'rgba(108, 117, 125, 0.1)', borderWidth: 2, tension: 0.1, fill: true }] },
            options: commonLineOptions,
            plugins: [valueLabelsPlugin]
        }));
    }

    // 7. Monthly Temperature Friction AVG Chart
    let temperatureLabels = ['100°C', '150°C', '200°C', '250°C', '300°C', '350°C', 'Fall'];
    let fields = ['Friction100_u', 'Friction150_u', 'Friction200_u', 'Friction250_u', 'Friction300_u', 'Friction350_u', 'FrictionFall_u'];
    let monthNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    let currentYear = new Date().getFullYear();

    let monthTempData = Array.from({ length: 12 }, () => Array.from({ length: fields.length }, () => ({ sum: 0, count: 0 })));

    if (testData && testData.length > 0) {
        testData.forEach(item => {
            if (!item.TestDate) return;
            let date = new Date(item.TestDate);
            if (date.getFullYear() === currentYear) {
                let month = date.getMonth();
                let frictions = frictionsByTest[item.TestID];
                if (frictions) {
                    let allRows = [...(frictions.n1 || []), ...(frictions.n2 || []), ...(frictions.n3 || [])];
                    if (allRows.length > 0) {
                        fields.forEach((field, fIndex) => {
                            allRows.forEach(row => {
                                if (row[field] !== null && row[field] !== undefined) {
                                    monthTempData[month][fIndex].sum += parseFloat(row[field]);
                                    monthTempData[month][fIndex].count++;
                                }
                            });
                        });
                    }
                }
            }
        });
    }

    let monthColors = [
        '#1f77b4', '#aec7e8', '#ff7f0e', '#ffbb78', 
        '#2ca02c', '#98df8a', '#d62728', '#ff9896', 
        '#9467bd', '#c5b0d5', '#8c564b', '#e377c2'
    ];

    let monthlyDatasets = [];
    for (let m = 0; m < 12; m++) {
        let hasDataInMonth = monthTempData[m].some(item => item.count > 0);
        if (hasDataInMonth) {
            let dataPoints = fields.map((f, fIndex) => {
                let cell = monthTempData[m][fIndex];
                return cell.count > 0 ? cell.sum / cell.count : null;
            });

            monthlyDatasets.push({
                label: monthNames[m] + ' ' + currentYear,
                data: dataPoints,
                borderColor: monthColors[m],
                backgroundColor: 'transparent',
                borderWidth: 1.5, 
                tension: 0.1,
                spanGaps: true
            });
        }
    }

    registerChart(new Chart(document.getElementById('monthlyTemperatureChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: temperatureLabels,
            datasets: monthlyDatasets
        },
        options: {
            animation: false,
            responsive: true,
            maintainAspectRatio: false,
            layout: { padding: { right: 18, top: 16 } },
            plugins: { 
                legend: { display: true, position: 'top' },
                title: { display: true, text: 'แนวโน้มค่าเฉลี่ย Friction แยกตามเดือน (แกน X: อุณหภูมิ) ประจำปี ' + currentYear }
            },
            scales: { 
                y: { 
                    min: 0.00,
                    max: 0.70,
                    ticks: {
                        stepSize: 0.10,
                        callback: function(value) {
                            return Number(value).toFixed(2);
                        }
                    }
                } 
            }
        },
        plugins: [valueLabelsPlugin]
    }));

    // วนลูปเรนเดอร์กราฟ Friction รวมของแต่ละ TestID ที่มีข้อมูล
    for (let testId in frictionsByTest) {
        let cleanId = testId.replace(/[^a-zA-Z0-9]/g, '_');
        renderCombinedFrictionChart(frictionsByTest[testId], cleanId);
    }

    // 8. วนลูปสร้างกราฟ Density และ %Porosity แยกตามแต่ละ Mold และ Product
    let moldData = @json($chartsPerMold ?? []);

    Object.keys(moldData).forEach(groupKey => {
        let safeId = groupKey.replace(/[^A-Za-z0-9]/g, '_');
        let item = moldData[groupKey];

        let labels = item.labels || [];
        let actualDensity = (item.actualDensity || []).map(v => (v === null || v === undefined || v === '') ? null : parseFloat(v));
        let targetDensity = (item.targetDensity || []).map(v => (v === null || v === undefined || v === '') ? null : parseFloat(v));
        let porosity = (item.porosity || []).map(v => (v === null || v === undefined || v === '') ? null : parseFloat(v));
        let sides = item.sides || [];
        let upperDensity = (item.upperDensity || []).map(v => (v === null || v === undefined || v === '') ? null : parseFloat(v));
        let lowerDensity = (item.lowerDensity || []).map(v => (v === null || v === undefined || v === '') ? null : parseFloat(v));
        let manyCavities = labels.length > 10;

        let backgroundColors = sides.map(side => {
            if (side === 'ซ้าย') return 'rgba(54, 162, 235, 0.75)';
            if (side === 'ขวา') return 'rgba(255, 159, 64, 0.75)';
            if (side === 'ซ้าย-ขวา') return 'rgba(153, 102, 255, 0.75)';
            return 'rgba(148, 163, 184, 0.65)';
        });

        // สร้างกราฟ Density
        let ctxDensity = document.getElementById('densityChart_' + safeId);
        if (ctxDensity) {
            registerChart(new Chart(ctxDensity.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Actual Density',
                            data: actualDensity,
                            backgroundColor: backgroundColors,
                            borderColor: '#64748b',
                            borderWidth: 1,
                            maxBarThickness: manyCavities ? 18 : 42
                        },
                        {
                            label: 'Target Density',
                            data: targetDensity,
                            type: 'line',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 2,
                            fill: false,
                            pointRadius: 0,
                            datalabels: { display: false }
                        },
                        {
                            label: 'Upper Limit',
                            data: upperDensity,
                            type: 'line',
                            borderColor: 'rgba(220, 53, 69, 0.8)',
                            borderDash: [5, 5],
                            borderWidth: 1.5,
                            fill: false,
                            pointRadius: 0,
                            datalabels: { display: false }
                        },
                        {
                            label: 'Lower Limit',
                            data: lowerDensity,
                            type: 'line',
                            borderColor: 'rgba(255, 193, 7, 0.8)',
                            borderDash: [5, 5],
                            borderWidth: 1.5,
                            fill: false,
                            pointRadius: 0,
                            datalabels: { display: false }
                        }
                    ]
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 16, top: 24 } },
                    plugins: {
                        legend: { position: 'bottom', labels: { boxWidth: 11, font: { size: 9 } } },
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            offset: 3,
                            rotation: manyCavities ? -45 : 0,
                            formatter: function(value, context) {
                                if (context.datasetIndex === 0) {
                                    if (value === null || value === undefined || isNaN(value)) return '';
                                    let idx = context.dataIndex;
                                    let numStr = manyCavities ? Number(value).toFixed(2) : Number(value).toFixed(4);
                                    if (manyCavities) {
                                        return numStr;
                                    }
                                    let sideLabel = sides[idx] || '';
                                    return sideLabel ? (sideLabel + '\n' + numStr) : numStr;
                                }
                                return '';
                            },
                            font: { size: manyCavities ? 7.5 : 8.5, weight: 'bold' },
                            color: '#1e293b'
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: { size: manyCavities ? 7 : 9 },
                                maxRotation: manyCavities ? 45 : 0,
                                minRotation: manyCavities ? 30 : 0
                            }
                        },
                        y: { beginAtZero: false, grace: manyCavities ? '28%' : '16%' }
                    }
                },
                plugins: [ChartDataLabels]
            }));
        }

        // สร้างกราฟ %Porosity
        let ctxPorosity = document.getElementById('porosityChart_' + safeId);
        if (ctxPorosity) {
            let maxLimitValue = 5.0;
            let porosityLimitLine = Array(porosity.length).fill(maxLimitValue);
            let hasNegative = porosity.some(v => typeof v === 'number' && !isNaN(v) && v < 0);

            let pointColors = porosity.map(val => (val > maxLimitValue ? '#dc3545' : '#0284c7'));
            let pointRadii = porosity.map(val => (val > maxLimitValue ? 4.5 : 3));

            registerChart(new Chart(ctxPorosity.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: '%Porosity',
                            data: porosity,
                            borderColor: '#0284c7',
                            backgroundColor: 'rgba(2, 132, 199, 0.12)',
                            borderWidth: 2,
                            tension: 0.1,
                            fill: true,
                            pointBackgroundColor: pointColors,
                            pointBorderColor: pointColors,
                            pointRadius: pointRadii
                        },
                        {
                            label: 'Max Limit (' + maxLimitValue + '%)',
                            data: porosityLimitLine,
                            type: 'line',
                            borderColor: '#dc3545',
                            borderDash: [5, 5],
                            borderWidth: 1.5,
                            fill: false,
                            pointRadius: 0,
                            datalabels: { display: false }
                        }
                    ]
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: { padding: { right: 16, top: 18, bottom: hasNegative ? 18 : 6 } },
                    plugins: {
                        legend: { 
                            position: 'top', 
                            labels: { boxWidth: 11, font: { size: 9.5 } } 
                        },
                        datalabels: {
                            align: function(context) {
                                let val = context.dataset.data[context.dataIndex];
                                return (typeof val === 'number' && val < 0) ? 'bottom' : 'top';
                            },
                            offset: 3,
                            rotation: manyCavities ? -45 : 0,
                            formatter: function(value) {
                                if (value === null || value === undefined || isNaN(value)) return '';
                                return Number(value).toFixed(2) + '%';
                            },
                            font: { size: manyCavities ? 7 : 8.5, weight: 'bold' },
                            color: function(context) {
                                let val = context.dataset.data[context.dataIndex];
                                return val > maxLimitValue ? '#dc3545' : '#1e293b';
                            }
                        }
                    },
                    scales: {
                        x: {
                            ticks: {
                                font: { size: manyCavities ? 7 : 9 },
                                maxRotation: manyCavities ? 45 : 0,
                                minRotation: manyCavities ? 30 : 0
                            }
                        },
                        y: { 
                            beginAtZero: !hasNegative, 
                            grace: '28%',
                            title: { display: true, text: '%Porosity' }
                        } 
                    }
                },
                plugins: [ChartDataLabels]
            }));
        }
    });
});
</script>

<style>
.table-sm-custom {
    font-size: 12px;
}
.table-sm-custom th, .table-sm-custom td {
    padding: 8px 10px !important;
    vertical-align: middle;
}
[data-bs-toggle="collapse"] .mdi-chevron-down {
    transition: transform 0.3s ease;
}
[data-bs-toggle="collapse"].collapsed .mdi-chevron-down,
[data-bs-toggle="collapse"][aria-expanded="false"] .mdi-chevron-down {
    transform: rotate(-90deg);
}
.btn-remove-card:hover {
    opacity: 0.7;
}
.card-wrapper {
    transition: all 0.3s ease;
}
.print-only-header {
    display: none;
}

@media print {
    @page {
        size: A4 portrait;
        margin: 10mm;
    }

    .print-only-header {
        display: block !important;
        break-after: avoid;
        page-break-after: avoid;
    }

    body {
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
        background: #ffffff !important;
        font-size: 10px;
        color: #1e293b;
        overflow: visible !important;
    }

    .no-print,
    .btn-remove-card,
    .mdi-chevron-down,
    nav,
    aside,
    .sidebar,
    .navbar,
    footer {
        display: none !important;
    }

    .container-fluid,
    .container-fluid > .main-report-card,
    .container-fluid > .main-report-card > .card-body,
    .card,
    .card-body,
    .collapse {
        display: block !important;
        height: auto !important;
        width: 100% !important;
        max-width: 100% !important;
        overflow: visible !important;
        visibility: visible !important;
    }

    .container-fluid > .main-report-card,
    .container-fluid > .main-report-card > .card-body {
        padding: 0 !important;
        margin: 0 !important;
        border: none !important;
        box-shadow: none !important;
    }

    .card-header {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        break-after: avoid !important;
        page-break-after: avoid !important;
    }

    .mold-subchart h6 {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
        break-after: avoid !important;
        page-break-after: avoid !important;
        margin-top: 4px !important;
        margin-bottom: 6px !important;
    }

    .card-wrapper,
    .card-wrapper .card,
    .mold-subchart,
    .chart-container-sm,
    .chart-container-md,
    .chart-container-lg,
    .chart-container-mold {
        box-shadow: none !important;
        border-color: #cbd5e1 !important;
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }

    .card-wrapper {
        margin-bottom: 12px !important;
    }

    .row {
        display: flex !important;
        flex-wrap: wrap !important;
        margin-left: -5px !important;
        margin-right: -5px !important;
        overflow: visible !important;
    }
    .row > [class*="col-"] {
        padding-left: 5px !important;
        padding-right: 5px !important;
    }
    .col-md-4 {
        flex: 0 0 33.333333% !important;
        max-width: 33.333333% !important;
    }
    .col-md-6 {
        flex: 0 0 50% !important;
        max-width: 50% !important;
    }
    .col-md-12 {
        flex: 0 0 100% !important;
        max-width: 100% !important;
    }

    .chart-container-sm {
        height: 195px !important;
    }
    .chart-container-md {
        height: 225px !important;
    }
    .chart-container-lg {
        height: 245px !important;
    }
    .chart-container-mold {
        height: 215px !important;
    }

    canvas {
        width: 100% !important;
        height: 100% !important;
        display: block !important;
    }

    .table-responsive {
        overflow: visible !important;
    }

    table {
        width: 100% !important;
        font-size: 9.5px !important;
    }

    th, td {
        padding: 5px 6px !important;
    }

    tr {
        break-inside: avoid !important;
        page-break-inside: avoid !important;
    }
}
</style>
@endpush