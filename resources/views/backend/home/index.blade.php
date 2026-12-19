@extends('backend.layouts.app-master')

@section('content')
    
    <div class="page-title-section border-bottom mb-1 d-lg-flex justify-content-between align-items-center d-block bg-theme-green">
        <div class="p-title">
            <h3 class="fw-bold text-white m-0">Dashboard</h3>
        </div>
        <div class="text-lg-end text-center position-relative">
            <div class="btn-group chart-filter-btns mt-lg-0 mt-4 gap-2 p-xxl-0 p-xl-0 p-lg-0 p-2" role="group">
                
                <button type="button" data-value="" class="btn btn-sm filters border-0 text-theme-green fw-bold  rounded bg-theme-green-light small">All</button>
                <button type="button" data-value="day" class="btn btn-sm filters border-0 text-theme-green fw-bold rounded bg-theme-green-light small">Day</button>
                <button type="button" data-value="week" class="btn btn-sm filters border-0 text-theme-green fw-bold rounded bg-theme-green-light small">Week</button>
                <button type="button" data-value="month" class="btn btn-sm filters border-0 text-theme-green fw-bold rounded bg-theme-green-light small">Month</button>
                <button type="button" data-value="3-months" class="btn btn-sm filters border-0 text-theme-green fw-bold rounded bg-theme-green-light small">3 Months</button>
                <small type="button" id="showDateFilterBox" class="btn btn-sm rounded bg-theme-green-light border-0 text-theme-green fw-bold">Custom</small>

            </div>
            <div id="dateFilterBox" class="my-4 shadow rounded p-4" style="display:none;">
                <div class=" row d-flex justify-content-between mt-1 text-start">

                    <div class="col-lg-6">
                        <small>From:</small>
                        <input type="hidden" value="" name="val" />
                        <input type="date" class="form-control p-2 start-date" name="created_at_from" value="">
                    </div>

                    <div class="col-lg-6">
                        <small>To:</small>
                        <input type="date" class="form-control p-2 end-date" name="created_at_to" value="">
                    </div>
                    <div class="col-lg-12 text-end border-top border-white pt-2 mt-4">
                        <button type="submit"
                            class="btn btn-sm rounded bg-theme-green mt-2 border-0 text-white fw-bold d-inline-flex align-items-center custom-date-search"
                            data-value="custom-date-search">
                            <i class="fa fa-solid fa fa-search me-2"></i> Search
                        </button>
                        <a href="{{ route('home.index') }}"><small type="button"
                                class="btn btn-sm rounded bg-theme-green mt-2 border-0 text-white fw-bold d-inline-flex align-items-center "><i
                                    class="fa fa-solid fa-arrows-rotate me-2"></i> Clear</small></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="page-content bg-white p-5 px-5">
        <div class="complaints-graph d-grid gap-2 ">
            <div class="row ">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Status</h5>
                            <div class="chart-container">
                                <div class="chart-legend d-flex gap-2"></div>
                            </div>
                            <canvas id="statusChart"  style="height:300px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Category</h5>
                            <div class="chart-container">
                                <div class="category-chart-legend d-flex gap-2 flex-wrap"></div>
                            </div>
                            <canvas id="categoryChart" style="height:300px"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
    <script>
        let statusChart   = null;
        let categoryChart = null;

        function getCountData(filterValue = '', customStartDate = null, customEndDate = null) 
        {
            $.ajax({
                url    : '{{ route('get.count.data') }}',
                method : 'POST',
                data   : { filterValue, customStartDate, customEndDate },
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },

                success: function (response) {

                    $('.loader').hide();
                    /* ---------- build arrays & legends (unchanged) ---------- */
                    const statusLabels  = [];
                    const statusData    = [];
                    let   statusLegend  = '';

                    Object.values(response.complaintStatus).forEach(item => {
                        statusLabels.push(item.name);
                        statusData.push(item.count);
                        statusLegend += `<span class="legend-color bg-theme-gray-light p-2 pr-5 pl-5 text-white fw-bold">
                                            <span>${item.name} :</span> <span class="bold count">${item.count}</span>
                                        </span>`;
                    });

                    const categoryLabels = [];
                    const categoryData   = [];
                    let   categoryLegend = '';

                    response.categoryComplaintCount.forEach(item => {
                        categoryLabels.push(item.category);
                        categoryData.push(item.total_complaints);
                        categoryLegend += `<span class="legend-color bg-theme-gray-light p-2 pr-5 pl-5 text-white fw-bold">
                                            <span>${item.category} : </span> <span class="bold count">${item.total_complaints}</span>
                                        </span>`;
                    });

                    $('.chart-legend').html(statusLegend);
                    $('.category-chart-legend').html(categoryLegend);

                    /* 2️⃣  destroy previous charts (if any) */
                    if (statusChart)   { statusChart.destroy();   statusChart   = null; }
                    if (categoryChart) { categoryChart.destroy(); categoryChart = null; }

                    /* 3️⃣  create fresh charts */
                    statusChart = new Chart(
                        document.getElementById('statusChart').getContext('2d'),
                        {
                            type : 'bar',
                            data : {
                                labels   : statusLabels,
                                datasets : [{
                                    label               : 'Status',
                                    data                : statusData,
                                    backgroundColor     : '#b7e9f3',
                                    hoverBackgroundColor: '#7ea1a8'
                                }]
                            },
                            options : {
                                scales : { yAxes : [{ ticks : { beginAtZero:true, stepSize:1 } }] }
                            }
                        }
                    );

                    categoryChart = new Chart(
                        document.getElementById('categoryChart').getContext('2d'),
                        {
                            type : 'bar',
                            data : {
                                labels   : categoryLabels,
                                datasets : [{
                                    label               : 'Category',
                                    data                : categoryData,
                                    backgroundColor     : '#b7e9f3',
                                    hoverBackgroundColor: '#7ea1a8'
                                }]
                            },
                            options : {
                                scales : { yAxes : [{ ticks : { beginAtZero:true, stepSize:1 } }] }
                            }
                        }
                    );
                },
                error: xhr => console.error('Error loading chart data:', xhr.responseText)
            });
        }

    $("#showDateFilterBox").click(function() {
        $("#dateFilterBox").toggle();
    });

    $(document).on('click', '.filters', function() {

        $('.loader').show();
        $('.filters').removeClass('btn-primary');
        $('.filters').addClass('btn-outline-primary');

        $(this).addClass('btn-primary');
        $(this).removeClass('btn-outline-primary');

        let filterValue = $(this).data("value");

        getCountData(filterValue);

    });

    $(document).on('click', '.custom-date-search', function() {

        $('.loader').show();
        let customStartDate = $(".start-date").val();
        let customEndDate = $(".end-date").val();
        $(".custom-date-search").prop("selectedIndex", 0);

        getCountData('', customStartDate, customEndDate);

    });

    $('.loader').show();
    getCountData();

    </script>
    
@endsection
