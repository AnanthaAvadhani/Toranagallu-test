<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo title;?></title>

    <!-- Bootstrap -->
    <link href="<?php echo asset_url();?>css/bootstrap.css" rel="stylesheet">
    <link href="<?php echo asset_url();?>css/style.css" rel="stylesheet">
    <link href="<?php echo asset_url();?>css/font-awesome.css" rel="stylesheet">

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    
    <?php echo $updatelogin; ?>
</head>
<body>
    
    <div id="myGrid" style="width: 100%; height: 450px; margin-top: 2px;" class="ag-blue"></div>
    
    <form id="form-validate" style="display: none;">
        <input type="hidden" name="unit" value="<?php echo isset($unit) ? $unit : '' ?>">
        <input type="hidden" name="start_date" value="<?php echo isset($start_date) ? $start_date : '' ?>">
        <input type="hidden" name="start_time" value="<?php echo isset($start_time) ? $start_time : '' ?>">
        <input type="hidden" name="end_date" value="<?php echo isset($end_date) ? $end_date : '' ?>">
        <input type="hidden" name="end_time" value="<?php echo isset($end_time) ? $end_time : '' ?>">
    </form>

    <!-- jQuery -->
    <script src="<?php echo asset_url();?>js/jquery.min.js"></script>
    <script src="<?php echo asset_url();?>js/jquery-ui.js"></script>
    <script src="<?php echo asset_url();?>js/bootstrap.min.js"></script>
    
    <!-- ag-Grid -->
    <script src="<?php echo asset_url();?>dist/ag-grid.js?ignore=notused36"></script>
    <link rel="stylesheet" type="text/css" href="<?php echo asset_url();?>dist/styles/ag-grid.css">
    <link rel="stylesheet" type="text/css" href="<?php echo asset_url();?>dist/styles/theme-blue.css">
    
    <script type="text/javascript">
    $(document).ready(function() {   
        // Set header information from parent window
        if(window.parent) {
            try {
                $("#unitname").html(window.parent.document.getElementById("hidunit") ? window.parent.document.getElementById("hidunit").value : "Group Report");
                var reportTypeSelect = window.parent.document.getElementById("reportType");
                if(reportTypeSelect) {
                    $("#reportType").html($(reportTypeSelect).find(":selected").text());
                }
                var startDate = window.parent.document.getElementById("start_date");
                var startTime = window.parent.document.getElementById("start_time");
                var endDate = window.parent.document.getElementById("end_date");
                var endTime = window.parent.document.getElementById("end_time");
                
                if(startDate && startTime && endDate && endTime) {
                    $("#period").html(startDate.value + " " + startTime.value + " To " + endDate.value + " " + endTime.value);
                }
            } catch(e) {
                console.log("Error accessing parent elements:", e);
            }
        }
    });

    function onBtShowLoading(){     
        if(gridOptions.api) {
            gridOptions.api.showLoadingOverlay();
        }
    }
    
    function onBtHide() {
        if(gridOptions.api) {
            gridOptions.api.hideOverlay();
        }
    }

    // Column definitions for non-cycle report
    var columnDefs = [
        {headerName: "Ladle No.", field: "ladleno", suppressFilter: true, cellClass: 'textAlign', width: 120, sortable: true},
        {headerName: "Non-Cycling Date", field: "non_cycling_date", suppressFilter: true, cellClass: 'textAlign', width: 180, sortable: true},
        {headerName: "Cycling Date", field: "cycling_date", suppressFilter: true, cellClass: 'textAlign', width: 180, sortable: true},
        {headerName: "Duration", field: "report", suppressFilter: true, cellClass: 'textAlign', width: 180, sortable: true},
        {headerName: "Remarks", field: "remarks", suppressFilter: true, cellClass: 'textAlignLeft', width: 200, sortable: true}
    ];
    
    var gridOptions = {
        debug: false,
        enableServerSideSorting: true,
        enableServerSideFilter: false,
        enableColResize: true,
        enableSorting: true,
        rowSelection: 'multiple',
        rowDeselection: true,
        overlayLoadingTemplate: '<span class="ag-overlay-loading-center">Please wait while your rows are loading</span>',
        columnDefs: columnDefs,
        rowModelType: 'infinite',
        paginationPageSize: 100,
        paginationOverflowSize: 2,
        maxConcurrentDatasourceRequests: 1,
        paginationInitialRowCount: 0,
        maxPagesInCache: 2,
        getRowNodeId: function(item) {
            // Generate unique ID based on ladleno and dates
            return item.ladleno + '_' + item.non_cycling_date + '_' + item.cycling_date;
        }
    };
    
    // Setup the grid after the page has finished loading
    document.addEventListener('DOMContentLoaded', function() {
        var gridDiv = document.querySelector('#myGrid');
        if(gridDiv) {
            new agGrid.Grid(gridDiv, gridOptions);
            onBtShowLoading();
            
            // Get data from parent window
            var httpResponse = window.parent.httpResponse || [];
            console.log("Data loaded:", httpResponse.length, "records");
            
            if(httpResponse && httpResponse.length > 0) {
                setRowData(httpResponse);
            } else {
                // Show empty message or error
                gridOptions.api.showNoRowsOverlay();
                console.warn("No data received from parent window");
            }
            
            setGridHeight();      
        } else {
            console.error("Grid container not found");
        }
    });
    
    var h;  
    $(document).ready(function(){
        h = $(document).height() - 50;
        if(h < 300) h = 300; // Minimum height
    });
    
    function setGridHeight(){
        $("#myGrid").css("height", h + "px");
        if(gridOptions.api) {
            gridOptions.api.sizeColumnsToFit();
        }
    }
    
    var datatoExport = [];
    
    function setRowData(allOfTheData) {
        // Give each row an id if not already present
        allOfTheData.forEach(function(data, index) {
            if(!data.id) {
                data.id = index + 1;
            }
        });
        
        var dataSource = {
            rowCount: null,
            getRows: function (params) {
                console.log('Loading rows: ' + params.startRow + ' to ' + params.endRow);
                onBtShowLoading();
                
                setTimeout(function () {
                    var dataAfterSortingAndFiltering = sortAndFilter(allOfTheData, params.sortModel, params.filterModel);
                    datatoExport = dataAfterSortingAndFiltering;
                    var rowsThisPage = dataAfterSortingAndFiltering.slice(params.startRow, params.endRow);
                    var lastRow = -1;
                    
                    if (dataAfterSortingAndFiltering.length <= params.endRow) {
                        lastRow = dataAfterSortingAndFiltering.length;
                    }
                    
                    params.successCallback(rowsThisPage, lastRow);
                    onBtHide();
                    
                    // Auto-size columns after data loads
                    if(gridOptions.api) {
                        setTimeout(function() {
                            gridOptions.api.sizeColumnsToFit();
                        }, 100);
                    }
                    
                }, 50);
            }
        };
        
        if(gridOptions.api) {
            gridOptions.api.setDatasource(dataSource);
            setGridHeight();
        }
    }
    
    function sortAndFilter(allOfTheData, sortModel, filterModel) {
        return sortData(sortModel, filterData(filterModel, allOfTheData));
    }
    
    function sortData(sortModel, data) {
        var sortPresent = sortModel && sortModel.length > 0;
        if (!sortPresent) {
            return data;
        }
        
        var resultOfSort = data.slice();
        resultOfSort.sort(function(a, b) {
            for (var k = 0; k < sortModel.length; k++) {
                var sortColModel = sortModel[k];
                var valueA = a[sortColModel.colId];
                var valueB = b[sortColModel.colId];
                
                if (valueA == valueB) {
                    continue;
                }
                
                if(valueA === null || valueA === undefined) {
                    valueA = "";
                }
                
                if(valueB === null || valueB === undefined) {
                    valueB = "";
                }
                
                var sortDirection = sortColModel.sort === 'asc' ? 1 : -1;
                
                // Handle date strings (assuming format: dd-mm-yyyy HH:MM:SS)
                if(sortColModel.colId === 'non_cycling_date' || sortColModel.colId === 'cycling_date') {
                    var dateA = parseDate(valueA);
                    var dateB = parseDate(valueB);
                    if(sortDirection == 1) {
                        return dateA - dateB;
                    } else {
                        return dateB - dateA;
                    }
                }
                // Handle duration strings (e.g., "68 days 16 hrs 21 mins")
                else if(sortColModel.colId === 'report') {
                    var durationA = parseDuration(valueA);
                    var durationB = parseDuration(valueB);
                    if(sortDirection == 1) {
                        return durationA - durationB;
                    } else {
                        return durationB - durationA;
                    }
                }
                // String comparison for other fields
                else if(valueA.toLowerCase() > valueB.toLowerCase()) {
                    return sortDirection;
                } else {
                    return sortDirection * -1;
                }
            }
            return 0;
        });
        return resultOfSort;
    }
    
    function filterData(filterModel, data) {
        // Simple filter implementation
        if (!filterModel) {
            return data;
        }
        
        var filterKeys = Object.keys(filterModel);
        if (filterKeys.length === 0) {
            return data;
        }
        
        return data.filter(function(item) {
            return filterKeys.every(function(filterKey) {
                var filter = filterModel[filterKey];
                var cellValue = item[filterKey];
                
                if (cellValue === null || cellValue === undefined) {
                    cellValue = '';
                }
                
                switch (filter.filterType) {
                    case 'text':
                        return cellValue.toString().toLowerCase().indexOf(filter.filter.toLowerCase()) >= 0;
                    default:
                        return true;
                }
            });
        });
    }
    
    // Helper function to parse date strings in dd-mm-yyyy HH:MM:SS format
    function parseDate(dateString) {
        if (!dateString) return 0;
        
        try {
            var parts = dateString.split(' ');
            var datePart = parts[0];
            var timePart = parts[1] || '00:00:00';
            
            var dateParts = datePart.split('-');
            var timeParts = timePart.split(':');
            
            if (dateParts.length === 3) {
                var day = parseInt(dateParts[0], 10);
                var month = parseInt(dateParts[1], 10) - 1; // Months are 0-based in JS
                var year = parseInt(dateParts[2], 10);
                
                var hour = parseInt(timeParts[0], 10) || 0;
                var minute = parseInt(timeParts[1], 10) || 0;
                var second = parseInt(timeParts[2], 10) || 0;
                
                return new Date(year, month, day, hour, minute, second).getTime();
            }
        } catch(e) {
            console.error("Error parsing date:", dateString, e);
        }
        return 0;
    }
    
    // Helper function to parse duration strings like "68 days 16 hrs 21 mins"
    function parseDuration(durationString) {
        if (!durationString) return 0;
        
        try {
            var totalMinutes = 0;
            var daysMatch = durationString.match(/(\d+)\s*days?/);
            var hoursMatch = durationString.match(/(\d+)\s*hrs?/);
            var minsMatch = durationString.match(/(\d+)\s*mins?/);
            
            if (daysMatch) totalMinutes += parseInt(daysMatch[1], 10) * 24 * 60;
            if (hoursMatch) totalMinutes += parseInt(hoursMatch[1], 10) * 60;
            if (minsMatch) totalMinutes += parseInt(minsMatch[1], 10);
            
            return totalMinutes;
        } catch(e) {
            console.error("Error parsing duration:", durationString, e);
        }
        return 0;
    }
    
    // Export functions (if needed)
    function exportToCSV() {
        if(gridOptions.api && datatoExport.length > 0) {
            var params = {
                skipHeader: false,
                skipFooters: true,
                skipGroups: true,
                fileName: 'non_cycle_report.csv'
            };
            gridOptions.api.exportDataAsCsv(params);
        }
    }
    
    function exportToExcel() {
        if(gridOptions.api && datatoExport.length > 0) {
            var params = {
                skipHeader: false,
                skipFooters: true,
                skipGroups: true,
                fileName: 'non_cycle_report.xlsx'
            };
            gridOptions.api.exportDataAsExcel(params);
        }
    }
    
    // Make functions available globally if needed
    window.exportToCSV = exportToCSV;
    window.exportToExcel = exportToExcel;
    </script>
    
    <!-- Optional: Add export buttons -->
    <div style="position: fixed; bottom: 10px; right: 10px; z-index: 1000;">
        <button onclick="exportToCSV()" class="btn btn-primary btn-sm" style="margin-right: 5px;">
            <i class="fa fa-download"></i> Export CSV
        </button>
        <button onclick="exportToExcel()" class="btn btn-success btn-sm">
            <i class="fa fa-file-excel-o"></i> Export Excel
        </button>
    </div>
</body>
</html>