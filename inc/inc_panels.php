<script>
    function displayAltitude(latlng) {
        // clicked on map
    }
    function getEarthCircumference(lat) {
        const R_e = 6378137; // Equatorial radius in meters
        const R_p = 6356752.314; // Polar radius in meters

        // Convert latitude to radians
        const latRad = lat * Math.PI / 180;

        // Calculate the Earth's radius at the given latitude using WGS84 ellipsoid formula
        const numerator = Math.pow(R_e * Math.cos(latRad), 2) + Math.pow(R_p * Math.sin(latRad), 2);
        const denominator = Math.pow(R_e * Math.cos(latRad), 2) + Math.pow(R_p * Math.sin(latRad), 2);

        const R_lat = Math.sqrt(numerator / denominator);

        // Calculate the Earth's circumference at this latitude
        const circumference = 2 * Math.PI * R_lat;

        return circumference; // Returns circumference in meters
    }
    function getViewHeightInKm(map) {
        // Get the bounds of the current map view
        var bounds = map.getBounds();

        // Get the coordinates of the corners of the map view
        var northWest = bounds.getNorthWest();
        var southEast = bounds.getSouthEast();

        // Calculate the distance between these two points in meters
        var distanceMeters = map.distance(northWest, southEast);

        // Convert the distance to kilometers
        if(distanceMeters > 1000) {
            distanceMeters = (distanceMeters / 1000).toFixed(2) + " km";
        }else{
            distanceMeters = distanceMeters.toFixed(2) + " meters";
        }
        $("#resolution").html(`${distanceMeters}`);

    }


</script>
<div id="map"></div>
<div id="resolution" style="position: fixed;
  bottom: 263px;
  left: 424px;
  background: #fff5;
  padding: 4px 15px;
  border: 1px solid #ddd;
  border-radius: 5px;"></div>
<div class="map-layer-control">
    <div class="row4">
        <select id="map_layer" class="select" style="min-width: 100px;" onChange="switchMapLayer($(this).val());"></select>
    </div>
</div>

<div id="history_view_control" class="history-view-control">
    <a href="#" onclick="historyRouteRouteToggle();" title="<? echo $la['ENABLE_DISABLE_ROUTE'];?>">
        <span class="icon-route-route" id="history_view_control_route"></span>
    </a>
    <a href="#" onclick="historyRouteSnapToggle();" title="<? echo $la['ENABLE_DISABLE_SNAP'];?>">
        <span class="icon-route-snap disabled" id="history_view_control_snap"></span>
    </a>
    <a href="#" onclick="historyRouteArrowsToggle();" title="<? echo $la['ENABLE_DISABLE_ARROWS'];?>">
        <span class="icon-route-arrow disabled" id="history_view_control_arrows"></span>
    </a>
    <a href="#" onclick="historyRouteDataPointsToggle();" title="<? echo $la['ENABLE_DISABLE_DATA_POINTS'];?>">
        <span class="icon-route-data-point disabled" id="history_view_control_data_points"></span>
    </a>
    <a href="#" onclick="historyRouteStopsToggle();" title="<? echo $la['ENABLE_DISABLE_STOPS'];?>">
        <span class="icon-route-stop" id="history_view_control_stops"></span>
    </a>
    <a href="#" onclick="historyRouteEventsToggle();" title="<? echo $la['ENABLE_DISABLE_EVENTS'];?>">
        <span class="icon-route-event" id="history_view_control_events"></span>
    </a>
    <a href="#" onclick="historyHideRoute();" title="<? echo $la['HIDE'];?>">
        <span class="icon-close"></span>
    </a>
</div>

<div id="camera_control" class="camera-control">
    <? echo $la['CAMERA']; ?>
</div>

<div id="street_view_control" class="street-view-control">
    <? echo $la['STREET_VIEW']; ?>
</div>

<div id="top_panel">
    <div class="tp-menu left-menu">
        <? if ($gsValues["ABOUT"] == 'true'){?>
            <div class="about-btn">
                <a href="#" onclick="$('#dialog_about').dialog('open');" title="<? echo $la['ABOUT']; ?>">
                    <img src="<? echo $gsValues['URL_ROOT'].'/img/'.$gsValues['LOGO_SMALL']; ?>" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($gsValues["HELP_PAGE"] == 'true'){?>
            <div class="help-btn">
                <a href="<? echo $gsValues['URL_HELP']; ?>" target="_blank" title="<? echo $la['HELP']; ?>">
                    <img src="theme/images/info.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <div class="settings-btn">
            <a href="#" onclick="settingsOpen();" title="<? echo $la['SETTINGS']; ?>">
                <img src="theme/images/settings.svg" border="0"/>
            </a>
        </div>
        <? if ($_SESSION["privileges_dashboard"] == true){?>
            <div class="dashboard-btn">
                <a href="#" onclick="dashboardOpen();" title="<? echo $la['DASHBOARD']; ?>">
                    <img src="theme/images/dashboard.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <div class="point-btn">
            <a href="#" onclick="$('#dialog_show_point').dialog('open');" title="<? echo $la['SHOW_POINT']; ?>">
                <img src="theme/images/marker.svg" border="0"/>
            </a>
        </div>
        <div class="search-btn">
            <a href="#" onclick="$('#dialog_address_search').dialog('open');" title="<? echo $la['ADDRESS_SEARCH']; ?>">
                <img src="theme/images/search.svg" border="0"/>
            </a>
        </div>
        <? if ($_SESSION["privileges_reports"] == true){?>
            <div class="report-btn">
                <a href="#" onclick="reportsOpen();" title="<? echo $la['REPORTS']; ?>">
                    <img src="theme/images/report.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if (($_SESSION["privileges_tachograph"] == true) && (1 == 0)){ // disabled till next version?>
            <div class="report-btn">
                <a href="#" onclick="tachographOpen();" title="<? echo $la['TACHOGRAPH']; ?>">
                    <img src="theme/images/tachograph.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_tasks"] == true){?>
            <div class="tasks-btn">
                <a href="#" onclick="tasksOpen();" title="<? echo $la['TASKS']; ?>">
                    <img src="theme/images/tasks.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_rilogbook"] == true){?>
            <div class="rilogbook-btn">
                <a href="#" onclick="rilogbookOpen();" title="<? echo $la['RFID_AND_IBUTTON_LOGBOOK']; ?>">
                    <img src="theme/images/logbook.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_dtc"] == true){?>
            <div class="dtc-btn">
                <a href="#" onclick="dtcOpen();" title="<? echo $la['DIAGNOSTIC_TROUBLE_CODES']; ?>">
                    <img src="theme/images/dtc.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_maintenance"] == true){?>
            <div class="maintenance-btn">
                <a href="#" onclick="maintenanceOpen();" title="<? echo $la['MAINTENANCE']; ?>">
                    <img src="theme/images/maintenance.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_expenses"] == true){?>
            <div class="expenses-btn">
                <a href="#" onclick="expensesOpen();" title="<? echo $la['EXPENSES']; ?>">
                    <img src="theme/images/expenses.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_object_control"] == true){?>
            <div class="cmd-btn">
                <a href="#" onclick="cmdOpen();" title="<? echo $la['OBJECT_CONTROL']; ?>">
                    <img src="theme/images/cmd.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_image_gallery"] == true){?>
            <div class="gallery-btn">
                <a href="#" onclick="imgOpen();" title="<? echo $la['IMAGE_GALLERY']; ?>">
                    <img src="theme/images/gallery.svg" border="0"/>
                </a>
            </div>
        <? } ?>
        <? if ($_SESSION["privileges_chat"] == true){?>
            <div class="chat-btn">
                <a href="#" onclick="chatOpen();" title="<? echo $la['CHAT']; ?>">
                    <img class="float-left" src="theme/images/chat.svg" border="0"/>
                    <span id="chat_msg_count">0</span>
                </a>
            </div>
        <? } ?>
    </div>

    <div class="tp-menu right-menu">
        <div class="select-language <? if ($_SESSION["cpanel_privileges"]){?>cp<? }?>">
            <select id="system_language" onChange="switchLanguageTracking();" class="select">
                <? echo getLanguageList(); ?>
            </select>
        </div>
        <? if ($_SESSION["cpanel_privileges"]){?>
            <div class="cpanel-btn">
                <a href="cpanel.php" title="<? echo $la['CONTROL_PANEL']; ?>">
                    <img src="theme/images/cogs-white.svg" border="0"/>
                </a>
            </div>
        <? }?>
        <? if ($_SESSION["billing"] == true){?>
            <div class="billing-btn">
                <a href="#" onclick="billingOpen();" title="<? echo $la['BILLING']; ?>">
                    <img class="float-left" src="theme/images/cart-white.svg" border="0"/>
                    <span id="billing_plan_count">0</span>
                </a>
            </div>
        <? }?>
        <div class="user-btn">
            <a href="#" onclick="settingsOpenUser();" title="<? echo $la['MY_ACCOUNT']; ?>">
                <img src="theme/images/user.svg" border="0"/>
                <span><? echo $_SESSION["username"];?></span>
            </a>
        </div>
        <div class="mobile-btn">
            <a href="mobile/tracking.php" title="<? echo $la['MOBILE_VERSION']; ?>">
                <img src="theme/images/mobile.svg" border="0"/>
            </a>
        </div>
        <div class="logout-btn">
            <a href="#" onclick="connectLogout();" title="<? echo $la['LOGOUT']; ?>">
                <img src="theme/images/logout.svg" border="0"/>
            </a>
        </div>
    </div>
</div>

<div id="side_panel">
    <ul>
        <li><a href="#side_panel_objects" onclick="datalistBottomSwitch('object');"><? echo $la['OBJECTS']; ?></a></li>
        <li><a href="#side_panel_events" onclick="datalistBottomSwitch('event');"><? echo $la['EVENTS']; ?></a></li>
        <li><a href="#side_panel_places" id="side_panel_places_tab"><? echo $la['PLACES']; ?></a></li>
        <li><a href="#side_panel_history" onclick="datalistBottomSwitch('route');"><? echo $la['HISTORY']; ?></a></li>
        <? if($_SESSION['privileges_search_object']){ ?>
            <li><a href="#side_panel_search" onclick="datalistBottomSwitch('search');"><? echo $la['SEARCH']; ?></a></li>
        <? } ?>
        <? if($_SESSION['privileges_who_has_been_there']){ ?>
            <li><a href="#side_panel_who_has_been_there" onclick="datalistBottomSwitch('who_has_been_there');"><? echo $la['WHO_HAS_BEEN_THERE']; ?></a></li>
        <? } ?>

    </ul>

    <div id="side_panel_objects">
        <div id="side_panel_objects_object_list">
            <table id="side_panel_objects_object_list_grid"></table>
        </div>
        <div id="side_panel_objects_dragbar">
        </div>
        <div id="side_panel_objects_object_data_list">
            <table id="side_panel_objects_object_data_list_grid"></table>
        </div>
    </div>

    <div id="side_panel_events">
        <div id="side_panel_events_event_list">
            <table id="side_panel_events_event_list_grid"></table>
            <div id="side_panel_events_event_list_grid_pager"></div>
        </div>
        <div id="side_panel_events_dragbar">
        </div>
        <div id="side_panel_events_event_data_list">
            <table id="side_panel_events_event_datalist_grid"></table>
        </div>
    </div>

    <div id="side_panel_places">
        <ul>
            <li><a href="#side_panel_places_markers" id="side_panel_places_markers_tab"><span><? echo $la['MARKERS']; ?> </span><span id="side_panel_places_markers_num"></span></a></li>
            <li><a href="#side_panel_places_routes" id="side_panel_places_routes_tab"><span><? echo $la['ROUTES']; ?> </span><span id="side_panel_places_routes_num"></span></a></li>
            <li><a href="#side_panel_places_zones" id="side_panel_places_zones_tab"><span><? echo $la['ZONES']; ?> </span><span id="side_panel_places_zones_num"></span></a></li>
        </ul>

        <div id="side_panel_places_markers">
            <div id="side_panel_places_marker_list">
                <table id="side_panel_places_marker_list_grid"></table>
                <div id="side_panel_places_marker_list_grid_pager"></div>
            </div>
        </div>

        <div id="side_panel_places_routes">
            <div id="side_panel_places_route_list">
                <table id="side_panel_places_route_list_grid"></table>
                <div id="side_panel_places_route_list_grid_pager"></div>
            </div>
        </div>

        <div id="side_panel_places_zones">
            <div id="side_panel_places_zone_list">
                <table id="side_panel_places_zone_list_grid"></table>
                <div id="side_panel_places_zone_list_grid_pager"></div>
            </div>
        </div>
    </div>
    <? if($_SESSION['privileges_who_has_been_there']){ ?>
        <div id="side_panel_who_has_been_there">
            <div id="side_panel_who_has_been_there_parameters">
                <div class="row2">
                    <div class="width35"><? echo $la['TIME_FROM']; ?></div>
                    <div class="width31">
                        <input readonly class="inputbox-calendar inputbox width100" id="side_panel_who_has_been_there_date_from" type="text" value=""/>
                    </div>
                    <div class="width2"></div>
                    <div class="width15">
                        <select id="side_panel_who_has_been_there_hour_from" class="select width100">
                            <? include ("inc/inc_dt.hours.php"); ?>
                        </select>
                    </div>
                    <div class="width2"></div>
                    <div class="width15">
                        <select id="side_panel_who_has_been_there_minute_from" class="select width100">
                            <? include ("inc/inc_dt.minutes.php"); ?>
                        </select>
                    </div>
                </div>
                <div class="row2">
                    <div class="width35"><? echo $la['TIME_TO']; ?></div>
                    <div class="width31">
                        <input readonly class="inputbox-calendar inputbox width100" id="side_panel_who_has_been_there_date_to" type="text" value=""/>
                    </div>
                    <div class="width2"></div>
                    <div class="width15">
                        <select id="side_panel_who_has_been_there_hour_to" class="select width100">
                            <? include ("inc/inc_dt.hours.php"); ?>
                        </select>
                    </div>
                    <div class="width2"></div>
                    <div class="width15">
                        <select id="side_panel_who_has_been_there_minute_to" class="select width100">
                            <? include ("inc/inc_dt.minutes.php"); ?>
                        </select>
                    </div>
                </div>

                <div class="row2">
                    <div class="width25"><? echo $la['RADIUS']; ?>(KM)</div>
                    <div class="width75"><input id="side_panel_who_has_been_there_radius" type="number" min="0.1" value="0.1" step="0.1" max="2" class=" width100" placeholder="<? echo $la['RADIUS in KM']; ?>"></div>
                </div>

                <div class="row2">
                    <div class="width100">
                        <div class="button-container" style="margin-top: 20px;">
                            <button class="mat-flat-button" style="cursor:pointer;" onclick="selectMap2()">
    <span class="button-text">
      <span style="font-size: 13px; color: #444" id="select_map_conditions"><? echo $la['CLICK_TO_PLACE_MARKER'] ?></span>
      <svg xmlns="http://www.w3.org/2000/svg" height="20" viewBox="0 0 24 24" width="20" fill="#000000">
        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5S10.62 6.5 12 6.5s2.5 1.12 2.5 2.5S13.38 11.5 12 11.5z"/>
      </svg>
    </span>
                                <span class="mat-ripple"></span>
                            </button>
                        </div>
                    </div>


                </div>
            </div>

            <div class="who_has_been_there_panel_search" style="overflow:hidden;"></div>
            <br>
            <div id="who_has_been_there_panel_search_result">
                <table id="who_has_been_there_panel_search_result_jqGrid"></table>
                <div id="who_has_been_there_panel_search_result_pager"></div>
            </div>

            <script>
                function whoHasBeenThereClear(){
                    $("#who_has_been_there_panel_search_result").html(`<table id="who_has_been_there_panel_search_result_jqGrid"></table>
            <div id="who_has_been_there_panel_search_result_pager"></div>`);
                    $(".who_has_been_there_panel_search").html("");
                    $(".panel_previewer_emptition_who_has_been_there").show();
                }
                function createDataTableJqGridWhoHasBeenThere(data) {
                    // Ensure that the div is empty before initializing the jqGrid
                    $(".who_has_been_there_panel_search").html("");
                    $(".panel_previewer_emptition_who_has_been_there").hide();

                    $(".who_has_been_there_panel_search").prepend('<div class="width100" style="display: flex; gap: 10px" ><input id="who_has_been_there_object_list_search" class="inputbox-search" type="text" value="" placeholder="' + la.SEARCH + '" maxlength="25"><input type="button" id="who_has_been_there_clear"  style="padding: 5px 15px 21px;" onclick="whoHasBeenThereClear()" value="' + la.CLEAR + '"></div>');
                    if ($("#who_has_been_there_panel_search_result_jqGrid").jqGrid('getGridParam', 'datatype') === 'local') {
                        // Grid is already initialized, just update data
                        $("#who_has_been_there_panel_search_result_jqGrid").jqGrid('clearGridData');
                        $("#who_has_been_there_panel_search_result_jqGrid").jqGrid('setGridParam', { data: data }).trigger('reloadGrid');
                    }else{
                        // Initialize jqGrid
                        $("#who_has_been_there_panel_search_result_jqGrid").jqGrid({
                            datatype: "local",
                            data: data, // Pass the data you received from the AJAX call
                            colNames: ['Name', 'Time ', "Location"],
                            colModel: [
                                {
                                    name: 'name',
                                    index: 'name',
                                    width: 150,
                                    sortable: true,
                                    search: true,
                                    formatter: function (cellValue, options, rowObject) {
                                        return rowObject.name;
                                    }
                                },
                                {
                                    name: 'dt_tracker',
                                    index: 'dt_tracker',
                                    width: 120,
                                    sortable: true,
                                    search: false,
                                    formatter: function (cellValue) {
                                        return cellValue; // Convert meters to kilometers
                                    }
                                },
                                {
                                    name: 'location',
                                    index: 'location',
                                    width: 120,
                                    sortable: true,
                                    search: false,
                                    sorttype: 'number',
                                    formatter: function (cellValue) {
                                        return cellValue; // Convert meters to kilometers
                                    }
                                }
                            ],
                            sortname: 'dt_tracker', // Initial sorting column
                            sortorder: 'desc', // Initial sorting order
                            viewrecords: true,
                            autowidth: true,
                            height: 'auto',
                            rowNum: 20,
                            pager: "#who_has_been_there_panel_search_result_pager", // Adds pagination
                            gridview: true, // Improves performance
                            loadonce: true, // Load all data at once
                            onSelectRow: function (e) {
                                objectSelect(e); objectPanToZoom(e)
                                // You can replace the alert with your own logic, e.g., opening a modal, loading details, etc.
                            },
                        });
                    }

                    $("#who_has_been_there_panel_search_object_list_search").bind("keyup", function(e){
                        var t = $("#swho_has_been_there_panel_search_result_jqGrid"),
                            a = t.jqGrid("getGridParam", "postData");
                        jQuery.extend(a, {
                            filters: "",
                            searchField: "search",
                            searchOper: "cn",
                            searchString: this.value.toLowerCase()
                        }), t.jqGrid("setGridParam", {
                            search: !0,
                            postData: a
                        }), t.trigger("reloadGrid")
                    });

                }
            </script>
            <div class="panel_previewer_emptition_who_has_been_there">
                <div class="ask_vt">
                    <div class="ims">
                        <svg xmlns="http://www.w3.org/2000/svg" width="233.541" height="177.146" viewBox="0 0 233.541 177.146">
                            <g id="find_nearest" transform="translate(-22.139 -17.058)">
                                <path id="Path_3866" data-name="Path 3866" d="M177.011,16.809c52.75,11.574,74.349,9.39,81.729,43.551s-52.206,93.094-52.206,93.094,4.673,31.471-51.577,35.647-165.577-122.265-117-148S124.261,5.235,177.011,16.809Z" transform="translate(-3.694 5.002)" fill="#f6f8fe"/>
                                <g id="Group_64449" data-name="Group 64449" transform="translate(-7495.288 -985.161)">
                                    <path id="Subtraction_9" data-name="Subtraction 9" d="M3.334,116.389h0a3.411,3.411,0,0,1-2.5-.834,3.412,3.412,0,0,1-.833-2.5v-97.6a3.07,3.07,0,0,1,.606-1.97,3.262,3.262,0,0,1,1.819-1.061L38.8,0l38.8,13.639L112.145.3l.909-.3a3.412,3.412,0,0,1,2.5.833,3.411,3.411,0,0,1,.834,2.5V63.948a38.444,38.444,0,0,0-38.8-.466V26.672L38.8,13.033V89.716l19.4,6.82c0,.1,0,.206,0,.322a38.248,38.248,0,0,0,2.47,13.579L38.8,102.749,4.243,116.086l-.909.3Z" transform="translate(7562.125 1033.625)" fill="#4e5d75"/>
                                    <path id="Path_3986" data-name="Path 3986" d="M3.71,15.619a15.6,15.6,0,0,0,11.454,4.717,15.6,15.6,0,0,0,11.454-4.717A15.6,15.6,0,0,0,31.335,4.164,15.6,15.6,0,0,0,26.619-7.29a15.6,15.6,0,0,0-11.454-4.717A15.6,15.6,0,0,0,3.71-7.29,15.6,15.6,0,0,0-1.007,4.164,15.6,15.6,0,0,0,3.71,15.619Zm33.016,4.717L54.581,38.19l-5.39,5.39L31.335,25.725V22.862l-1.011-1.011a22.369,22.369,0,0,1-15.16,5.559A22.729,22.729,0,0,1-1.428,20.672,22.308,22.308,0,0,1-8.25,4.164,22.585,22.585,0,0,1-1.428-12.428,22.585,22.585,0,0,1,15.164-19.25a22.308,22.308,0,0,1,16.508,6.822A22.729,22.729,0,0,1,38.41,4.164a22.985,22.985,0,0,1-1.684,8,25.753,25.753,0,0,1-3.874,7.159l1.011,1.011Z" transform="translate(7639.241 1122.535)" fill="#4e5d75"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="texos" style="text-align: center">
                        <? echo $la['WHO_HAS_MESSAGE_NOTI'] ?>
                    </div>
                </div>
            </div>

        </div>
    <? } ?>
    <? if($_SESSION['privileges_search_object']){ ?>

        <div id="side_panel_search">
            <div id="side_panel_search_parameters">
                <div class="row2">
                    <div class="width25"><? echo $la['LOCATION']; ?></div>
                    <div class="width75"><input id="side_panel_search_location" class=" width100" placeholder="<? echo $la['SEARCH']; ?> <? echo $la['LOCATION']; ?>"></div>
                </div>
                <div class="row2">
                    <div class="width25"><? echo $la['RADIUS']; ?>(KM)</div>
                    <div class="width75"><input id="side_panel_search_radius" type="number" min="1" value="50" max="1000" class=" width100" placeholder="<? echo $la['RADIUS in KM']; ?>"></div>
                </div>

                <hr style="color: #ddd">
                <div class="row3">
                    <input style="width: 100px; margin-right: 3px;float: right" class="button" type="button" value="<? echo $la['SEARCH']; ?>" onclick="searchLoadData();"/>
                    <input style="width: 100px; margin-right: 3px;float: right" class="button" type="button" value="<? echo $la['CLEAR']; ?>" onclick="clearSearchData();"/>
                </div>
            </div>
            <script>
                function clearSearchData(){
                    document.getElementById('side_panel_search_location').value = "";
                    document.getElementById('side_panel_search_radius').value = "50";
                    $("#side_panel_search_result").html('<table id="side_panel_search_result_jqGrid"></table><div id="side_panel_search_result_pager"></div>');
                    $(".search_panel_search").html('');
                    $(".panel_previewer_emptition").show();
                }
                function initAutocomplete() {
                    var input = document.getElementById('side_panel_search_location');
                    var autocomplete = new google.maps.places.Autocomplete(input);

                    autocomplete.addListener('place_changed', function() {
                        var place = autocomplete.getPlace();
                        if (!place.geometry) {
                            console.log("No details available for input: '" + place.name + "'");
                            return;
                        }
                    });
                }

                google.maps.event.addDomListener(window, 'load', initAutocomplete);
                function searchLoadData(){
                    var input = document.getElementById('side_panel_search_location');
                    var radiusInput = document.getElementById('side_panel_search_radius');
                    let address = input.value;
                    let radius = radiusInput.value;
                    if(address !== '' || $.trim(address) !== '') {
                        $.ajax({
                            url:'func/fn.search.object.php',
                            data: `location=${address}&radius=${radius}`,
                            beforeSend:function(){
                                $('#loading_data_panel').show();
                            },
                            success:function(data){
                                $('#loading_data_panel').hide();
                                data = JSON.parse(data);
                                if(data.message && data.message !== ''){
                                    notifyBox("error", 'Search', data.message)
                                }
                                if(data.success && data.success !== ''){
                                    notifyBox("info", 'Search', data.success)

                                    for(let i = 0; i< data.data.length; i++){
                                        if(data.data[i].imei){
                                            data.data[i].id = data.data[i].imei;
                                            data.data[i].name = settingsObjectData[data.data[i].imei].name;
                                            data.data[i].search = settingsObjectData[data.data[i].imei].name.toLowerCase() + " " + data.data[i].imei;
                                        }
                                    }
                                    createDataTableJqGrid(data.data);
                                }
                            }
                        });
                    }
                }

                function createDataTableJqGrid(data) {
                    // Ensure that the div is empty before initializing the jqGrid
                    $(".search_panel_search .width72").remove();
                    $(".panel_previewer_emptition").hide();

                    $(".search_panel_search").prepend('<div class="width72" style="float:right" ><input style="float:right" id="side_panel_search_object_list_search" class="inputbox-search" type="text" value="" placeholder="' + la.SEARCH + '" maxlength="25"></div>');
                    if ($("#side_panel_search_result_jqGrid").jqGrid('getGridParam', 'datatype') === 'local') {
                        // Grid is already initialized, just update data
                        $("#side_panel_search_result_jqGrid").jqGrid('clearGridData');
                        $("#side_panel_search_result_jqGrid").jqGrid('setGridParam', { data: data }).trigger('reloadGrid');
                    }else{
                        // Initialize jqGrid
                        $("#side_panel_search_result_jqGrid").jqGrid({
                            datatype: "local",
                            data: data, // Pass the data you received from the AJAX call
                            colNames: ['Name', 'Distance ', 'Duration '],
                            colModel: [
                                {
                                    name: 'name',
                                    index: 'name',
                                    width: 150,
                                    sortable: true,
                                    search: true,
                                    formatter: function (cellValue, options, rowObject) {
                                        return rowObject.name;
                                    }
                                },
                                {
                                    name: 'distance',
                                    index: 'distance',
                                    width: 120,
                                    sortable: true,
                                    search: false,
                                    sorttype: 'number',
                                    formatter: function (cellValue) {
                                        return (cellValue / 1000).toFixed(2) + ' km'; // Convert meters to kilometers
                                    }
                                },
                                {
                                    name: 'duration',
                                    index: 'duration',
                                    width: 100,
                                    sortable: true,
                                    search: false,
                                    formatter: function (cellValue) {
                                        return cellValue;
                                    }
                                }
                            ],
                            sortname: 'distance', // Initial sorting column
                            sortorder: 'asc', // Initial sorting order
                            viewrecords: true,
                            autowidth: true,
                            height: 'auto',
                            rowNum: 20,
                            pager: "#side_panel_search_result_pager", // Adds pagination
                            gridview: true, // Improves performance
                            loadonce: true, // Load all data at once
                            onSelectRow: function (e) {
                                objectSelect(e); objectPanToZoom(e)
                                // You can replace the alert with your own logic, e.g., opening a modal, loading details, etc.
                            },
                        });
                    }

                    $("#side_panel_search_object_list_search").bind("keyup", function(e){
                        var t = $("#side_panel_search_result_jqGrid"),
                            a = t.jqGrid("getGridParam", "postData");
                        jQuery.extend(a, {
                            filters: "",
                            searchField: "search",
                            searchOper: "cn",
                            searchString: this.value.toLowerCase()
                        }), t.jqGrid("setGridParam", {
                            search: !0,
                            postData: a
                        }), t.trigger("reloadGrid")
                    });

                }

            </script>
            <div class="search_panel_search" style="overflow:hidden;"></div>
            <br>
            <div id="side_panel_search_result">
                <table id="side_panel_search_result_jqGrid"></table>
                <div id="side_panel_search_result_pager"></div>
            </div>

            <div class="panel_previewer_emptition">
                <div class="ask_vt">
                    <div class="ims">
                        <svg xmlns="http://www.w3.org/2000/svg" width="233.541" height="177.146" viewBox="0 0 233.541 177.146">
                            <g id="find_nearest" transform="translate(-22.139 -17.058)">
                                <path id="Path_3866" data-name="Path 3866" d="M177.011,16.809c52.75,11.574,74.349,9.39,81.729,43.551s-52.206,93.094-52.206,93.094,4.673,31.471-51.577,35.647-165.577-122.265-117-148S124.261,5.235,177.011,16.809Z" transform="translate(-3.694 5.002)" fill="#f6f8fe"/>
                                <g id="Group_64449" data-name="Group 64449" transform="translate(-7495.288 -985.161)">
                                    <path id="Subtraction_9" data-name="Subtraction 9" d="M3.334,116.389h0a3.411,3.411,0,0,1-2.5-.834,3.412,3.412,0,0,1-.833-2.5v-97.6a3.07,3.07,0,0,1,.606-1.97,3.262,3.262,0,0,1,1.819-1.061L38.8,0l38.8,13.639L112.145.3l.909-.3a3.412,3.412,0,0,1,2.5.833,3.411,3.411,0,0,1,.834,2.5V63.948a38.444,38.444,0,0,0-38.8-.466V26.672L38.8,13.033V89.716l19.4,6.82c0,.1,0,.206,0,.322a38.248,38.248,0,0,0,2.47,13.579L38.8,102.749,4.243,116.086l-.909.3Z" transform="translate(7562.125 1033.625)" fill="#4e5d75"/>
                                    <path id="Path_3986" data-name="Path 3986" d="M3.71,15.619a15.6,15.6,0,0,0,11.454,4.717,15.6,15.6,0,0,0,11.454-4.717A15.6,15.6,0,0,0,31.335,4.164,15.6,15.6,0,0,0,26.619-7.29a15.6,15.6,0,0,0-11.454-4.717A15.6,15.6,0,0,0,3.71-7.29,15.6,15.6,0,0,0-1.007,4.164,15.6,15.6,0,0,0,3.71,15.619Zm33.016,4.717L54.581,38.19l-5.39,5.39L31.335,25.725V22.862l-1.011-1.011a22.369,22.369,0,0,1-15.16,5.559A22.729,22.729,0,0,1-1.428,20.672,22.308,22.308,0,0,1-8.25,4.164,22.585,22.585,0,0,1-1.428-12.428,22.585,22.585,0,0,1,15.164-19.25a22.308,22.308,0,0,1,16.508,6.822A22.729,22.729,0,0,1,38.41,4.164a22.985,22.985,0,0,1-1.684,8,25.753,25.753,0,0,1-3.874,7.159l1.011,1.011Z" transform="translate(7639.241 1122.535)" fill="#4e5d75"/>
                                </g>
                            </g>
                        </svg>
                    </div>
                    <div class="texos">
                        <? echo $la['SEARCH_MESSAGE_NOTI'] ?>
                    </div>
                </div>
            </div>
        </div>
    <? } ?>

    <div id="side_panel_history">
        <div id="side_panel_history_parameters">
            <div class="row2">
                <div class="width35"><? echo $la['OBJECT']; ?></div>
                <div class="width65"><select id="side_panel_history_object_list" class="select-search width100"></select></div>
            </div>
            <div class="row2">
                <div class="width35"><? echo $la['FILTER'];?></div>
                <div class="width65">
                    <select id="side_panel_history_filter" class="select width100" onchange="switchDateFilter('history');">
                        <option value="0" selected><? echo $la['CUSTOM'];?></option>
                        <option value="1"><? echo $la['LAST_HOUR'];?></option>
                        <option value="2"><? echo $la['TODAY'];?></option>
                        <option value="3"><? echo $la['YESTERDAY'];?></option>
                        <option value="4"><? echo $la['BEFORE_2_DAYS'];?></option>
                        <option value="5"><? echo $la['BEFORE_3_DAYS'];?></option>
                        <option value="6"><? echo $la['THIS_WEEK'];?></option>
                        <option value="7"><? echo $la['LAST_WEEK'];?></option>
                        <option value="8"><? echo $la['THIS_MONTH'];?></option>
                        <option value="9"><? echo $la['LAST_MONTH'];?></option>
                    </select>
                </div>
            </div>
            <div class="row2">
                <div class="width35"><? echo $la['TIME_FROM']; ?></div>
                <div class="width31">
                    <input readonly class="inputbox-calendar inputbox width100" id="side_panel_history_date_from" type="text" value=""/>
                </div>
                <div class="width2"></div>
                <div class="width15">
                    <select id="side_panel_history_hour_from" class="select width100">
                        <? include ("inc/inc_dt.hours.php"); ?>
                    </select>
                </div>
                <div class="width2"></div>
                <div class="width15">
                    <select id="side_panel_history_minute_from" class="select width100">
                        <? include ("inc/inc_dt.minutes.php"); ?>
                    </select>
                </div>
            </div>
            <div class="row2">
                <div class="width35"><? echo $la['TIME_TO']; ?></div>
                <div class="width31">
                    <input readonly class="inputbox-calendar inputbox width100" id="side_panel_history_date_to" type="text" value=""/>
                </div>
                <div class="width2"></div>
                <div class="width15">
                    <select id="side_panel_history_hour_to" class="select width100">
                        <? include ("inc/inc_dt.hours.php"); ?>
                    </select>
                </div>
                <div class="width2"></div>
                <div class="width15">
                    <select id="side_panel_history_minute_to" class="select width100">
                        <? include ("inc/inc_dt.minutes.php"); ?>
                    </select>
                </div>
            </div>

            <div class="row3">
                <div class="width35"><? echo $la['STOPS']; ?></div>
                <div class="width31">
                    <select id="side_panel_history_stop_duration" class="select width100">
                        <option value="1">> 1 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="2">> 2 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="5">> 5 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="10">> 10 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="20">> 20 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="30">> 30 <? echo $la['UNIT_MIN']; ?></option>
                        <option value="60">> 1 <? echo $la['UNIT_H']; ?></option>
                        <option value="120">> 2 <? echo $la['UNIT_H']; ?></option>
                        <option value="300">> 5 <? echo $la['UNIT_H']; ?></option>
                    </select>
                </div>
            </div>

            <div class="row3">
                <input style="width: 100px; margin-right: 3px;" class="button" type="button" value="<? echo $la['SHOW']; ?>" onclick="historyLoadRoute();"/>
                <input style="width: 100px; margin-right: 3px;" class="button" type="button" value="<? echo $la['HIDE']; ?>" onclick="historyHideRoute();"/>
                <input style="width: 134px;" id="side_panel_history_import_export_action_menu_button" class="button" type="button" value="<? echo $la['IMPORT_EXPORT']; ?>"/>
            </div>
        </div>
        <div class="history_route_dt_more">

        </div>
        <div id="side_panel_history_route">
            <table id="side_panel_history_route_detail_list_grid"></table>
        </div>

        <div id="side_panel_history_dragbar">
        </div>

        <div id="side_panel_history_route_data_list">
            <table id="side_panel_history_route_datalist_grid"></table>
        </div>
    </div>
</div>

<div id="bottom_panel">
    <div class="controls">
        <a href="#" onclick="hideBottomPanel();" title="<? echo $la['HIDE'];?>">
            <span class="icon-close"></span>
        </a>
    </div>

    <div id="bottom_panel_tabs" style="height: 100%;">
        <ul>
            <li id="bottom_panel_datalist_tab"><a href="#bottom_panel_datalist"><? echo $la['DATA']; ?></a></li>
            <li><a href="#bottom_panel_graph"><? echo $la['GRAPH']; ?></a></li>
            <li><a href="#bottom_panel_msg"><? echo $la['MESSAGES']; ?></a></li>
        </ul>

        <div id="bottom_panel_datalist" class="datalist">
            <div id="bottom_panel_datalist_object_data_list" class="datalist-item-list">
                <div class="data-item-text"><? echo $la['NO_OBJECT_SELECTED']; ?></div>
            </div>
            <div id="bottom_panel_datalist_event_data_list" class="datalist-item-list" style="display: none;">
                <div class="data-item-text"><? echo $la['NO_EVENT_SELECTED']; ?></div>
            </div>
            <div id="bottom_panel_datalist_route_data_list" class="datalist-item-list" style="display: none;">
                <div class="data-item-text"><? echo $la['NO_HISTORY_LOADED']; ?></div>
            </div>
        </div>

        
        <div id="bottom_panel_graph">
            <div class="graph-controls">

            <style>
                .ms-parent.select-multiple{
                    width: 120px !important;
                }
            </style>
                <div class="graph-controls-left"  style="display:flex !important;" >
                    
                    <select multiple="multiple" id="bottom_panel_graph_data_source" class="select-multiple" style="width:120px !important;" onchange="historyRouteChangeGraphSource();"></select>
                    <a href="#" onclick="historyRoutePlay();">
                        <div class="panel-button" title="<? echo $la['PLAY'];?>">
                            <img src="theme/images/play.svg" width="12px" border="0"/>
                        </div>
                    </a>
                    <a href="#" onclick="historyRoutePause();">
                        <div class="panel-button" title="<? echo $la['PAUSE'];?>">
                            <img src="theme/images/pause.svg" width="12px" border="0"/>
                        </div>
                    </a>
                    <a href="#" onclick="historyRouteStop();">
                        <div class="panel-button" title="<? echo $la['STOP'];?>">
                            <img src="theme/images/stop.svg" width="12px" border="0"/>
                        </div>
                    </a>
                    <select id="bottom_panel_graph_play_speed" class="select" style="width:50px;">
                        <option value=1>x1</option>
                        <option value=2>x2</option>
                        <option value=3>x3</option>
                        <option value=4>x4</option>
                        <option value=5>x5</option>
                        <option value=6>x6</option>
                    </select>
                </div>
                <div class="graph-controls-right">
                    <div id="bottom_panel_graph_label" class="graph-label"></div>

                    <a href="#" onclick="graphPanLeft();">
                        <div class="panel-button" title="<? echo $la['PAN_LEFT'];?>">
                            <img src="theme/images/arrow-left.svg" width="12px" border="0"/>
                        </div>
                    </a>

                    <a href="#" onclick="graphPanRight();">
                        <div class="panel-button" title="<? echo $la['PAN_RIGHT'];?>">
                            <img src="theme/images/arrow-right.svg" width="12px" border="0"/>
                        </div>
                    </a>

                    <a href="#" onclick="graphZoomIn();">
                        <div class="panel-button" title="<? echo $la['ZOOM_IN'];?>">
                            <img src="theme/images/plus.svg" width="12px" border="0"/>
                        </div>
                    </a>

                    <a href="#" onclick="graphZoomOut();">
                        <div class="panel-button" title="<? echo $la['ZOOM_OUT'];?>">
                            <img src="theme/images/minus.svg" width="12px" border="0"/>
                        </div>
                    </a>
                </div>
            </div>

            <div id="bottom_panel_graph_plot"></div>
        </div>
        <div id="bottom_panel_msg">
            <table id="bottom_panel_msg_list_grid"></table>
            <div id="bottom_panel_msg_list_grid_pager"></div>
        </div>
    </div>
</div>

<a href="#" onclick="showHideLeftPanel();">
    <div id="side_panel_dragbar">
    </div>
</a>

<a href="#" onclick="showBottomPanel();">
    <div id="bottom_panel_dragbar">
    </div>
</a>