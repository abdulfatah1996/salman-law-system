{{-- resources/views/livewire/admin/dashboard/cases-by-status-chart.blade.php --}}
<div class="card card-height-100">
    <div class="card-header align-items-center d-flex">
        <h4 class="card-title mb-0 flex-grow-1">القضايا حسب الحالة</h4>
        <div class="flex-shrink-0">
            <div class="dropdown card-header-dropdown">
                <a class="text-reset dropdown-btn" href="#" data-bs-toggle="dropdown" aria-haspopup="true"
                    aria-expanded="false">
                    <span class="text-muted">خيارات <i class="mdi mdi-chevron-down ms-1"></i></span>
                </a>
            </div>
        </div>
    </div>

    <div class="card-body">
        {{-- مهم: data-colors تقرأ ألوان الثيم (Metrica/Vezir) --}}
        <div id="cases-by-status" class="apex-charts" dir="ltr"
            data-colors='["--vz-primary","--vz-success","--vz-warning","--vz-danger","--vz-info"]'
            style="min-height: 333px"></div>
    </div>
</div>

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

    <script>
        (function() {
            "use strict";

            // Helper لقراءة ألوان الثيم من data-colors
            function getChartColorsArray(chartId) {
                var el = document.getElementById(chartId);
                if (!el) return [];
                var colors = el.getAttribute('data-colors');
                var parsed = [];
                if (colors) {
                    try {
                        parsed = JSON.parse(colors.replace(/&quot;/g, '"'));
                    } catch (e) {
                        parsed = [];
                    }
                }
                return parsed.map(function(value) {
                    var v = value.replace(' ', '');
                    if (v.indexOf('--') !== -1) {
                        var c = getComputedStyle(document.documentElement).getPropertyValue(v);
                        return c ? c.trim() : v;
                    }
                    return v;
                });
            }

            function renderCasesByStatus(labels, series) {
                if (typeof ApexCharts === 'undefined') {
                    console.warn('ApexCharts not loaded. Ensure apexcharts.min.js is included.');
                    return;
                }
                var el = document.querySelector('#cases-by-status');
                if (!el) return;

                var colors = getChartColorsArray('cases-by-status');
                if (window.casesByStatusChart) {
                    window.casesByStatusChart.destroy();
                }
                var options = {
                    chart: {
                        type: 'donut',
                        height: 333
                    },
                    labels: labels,
                    series: series,
                    colors: colors,
                    legend: {
                        position: 'bottom'
                    },
                    stroke: {
                        show: false
                    },
                    dataLabels: {
                        enabled: true,
                        formatter: function(val) {
                            return val.toFixed(1) + '%';
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '64%'
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val.toLocaleString();
                            }
                        }
                    }
                };
                window.casesByStatusChart = new ApexCharts(el, options);
                window.casesByStatusChart.render();
            }

            // أول تشغيل
            document.addEventListener('livewire:load', function() {
                renderCasesByStatus(@json($labels), @json($series));
            });

            // في حال عملت تحديث AJAX أو re-render
            document.addEventListener('livewire:navigated', function() {
                renderCasesByStatus(@json($labels), @json($series));
            });
        })();
    </script>
@endpush
