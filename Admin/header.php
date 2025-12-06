<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Voler Admin Dashboard</title>

    <link rel="stylesheet" href="Assets/css/bootstrap.css">

    <link rel="stylesheet" href="Assets/vendors/chartjs/Chart.min.css">

    <link rel="stylesheet" href="Assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="Assets/css/app.css">
    <link rel="shortcut icon" href="Assets/images/favicon.svg" type="image/x-icon">
</head>

<body>
    <div id="app">
        <div id="sidebar" class='active'>
            <div class="sidebar-wrapper active">
                <div class="sidebar-header">
                    <img src="Assets/images/logo.svg" alt="" srcset="">
                </div>
                <div class="sidebar-menu">
                    <ul class="menu">

                        <li class="sidebar-item active ">
                            <a href="adminhome.php" class='sidebar-link'>
                                <i data-feather="home" width="20"></i>
                                <span>Dashboard</span>
                            </a>

                        </li>





                        <li class='sidebar-title'>Registration</li>



                        <!-- <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i data-feather="file-text" width="20"></i>
                                <span>Form Elements</span>
                            </a>

                            <ul class="submenu ">

                                <li>
                                    <a href="form-element-input.html">Input</a>
                                </li>

                                <li>
                                    <a href="form-element-input-group.html">Input Group</a>
                                </li>

                                <li>
                                    <a href="form-element-select.html">Select</a>
                                </li>

                                <li>
                                    <a href="form-element-radio.html">Radio</a>
                                </li>

                                <li>
                                    <a href="form-element-checkbox.html">Checkbox</a>
                                </li>

                                <li>
                                    <a href="form-element-textarea.html">Textarea</a>
                                </li>

                            </ul>

                        </li> -->




                        <li class="sidebar-item  ">
                            <a href="district.php" class='sidebar-link'>
                                <i data-feather="layout" width="20"></i>
                                <span>District</span>
                            </a>

                        </li>




                        <li class="sidebar-item  ">
                            <a href="location.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>Location</span>
                            </a>

                        </li>


                        <li class="sidebar-item  ">
                            <a href="category.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>Category</span>
                            </a>

                        </li>









                        <li class='sidebar-title'>View</li>



                        <li class="sidebar-item  ">
                            <a href="districtview.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>View District</span>
                            </a>

                        </li>

                        <li class="sidebar-item  ">
                            <a href="locationview.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>View Location</span>
                            </a>

                        </li>


                        <li class="sidebar-item  ">
                            <a href="categoryview.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>View Category</span>
                            </a>

                        </li>


                        <li class="sidebar-item  ">
                            <a href="ownerverification.php" class='sidebar-link'>
                                <i data-feather="layers" width="20"></i>
                                <span>Owner Verification</span>
                            </a>

                        </li>



                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i data-feather="trending-up" width="20"></i>
                                <span>Reports</span>
                            </a>

                            <ul class="submenu ">

                                <li>
                                    <a href="ui-chart-chartjs.html">Report 1</a>
                                </li>

                                <li>
                                    <a href="ui-chart-apexchart.html">Report 2</a>
                                </li>

                            </ul>

                        </li>




                        <li class='sidebar-title'>Settings</li>



                        <li class="sidebar-item  has-sub">
                            <a href="#" class='sidebar-link'>
                                <i data-feather="settings" width="20"></i>
                                <span>Settings</span>
                            </a>

                            <ul class="submenu ">

                                <li>
                                    <a href="auth-login.html">SMPT Server Settings</a>
                                </li>

                                <li>
                                    <a href="auth-register.html">Logout</a>
                                </li>


                            </ul>

                        </li>








                    </ul>
                </div>
                <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
            </div>
        </div>
        <div id="main">
            <nav class="navbar navbar-header navbar-expand navbar-light">
                <a class="sidebar-toggler" href="#"><span class="navbar-toggler-icon"></span></a>
                <button class="btn navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav d-flex align-items-center navbar-light ml-auto">
                        <li class="dropdown nav-icon">
                            <a href="#" data-toggle="dropdown"
                                class="nav-link  dropdown-toggle nav-link-lg nav-link-user">
                                <div class="d-lg-inline-block">
                                    <i data-feather="bell"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-large">
                                <h6 class='py-2 px-4'>Notifications</h6>
                                <ul class="list-group rounded-none">
                                    <li class="list-group-item border-0 align-items-start">
                                        <div class="avatar bg-success mr-3">
                                            <span class="avatar-content"><i data-feather="shopping-cart"></i></span>
                                        </div>
                                        <div>
                                            <h6 class='text-bold'>New Order</h6>
                                            
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </li>

                        <li class="dropdown">
                            <a href="#" data-toggle="dropdown"
                                class="nav-link dropdown-toggle nav-link-lg nav-link-user">
                                <div class="avatar mr-1">
                                <img class="w-20 h-10 rounded" src="Assets/images/heisenberg/h.jpg" alt="Default avatar">
                                </div>
                                <div class="avatar mr-1">Hi, Admin</div>
                            </a>

                        </li>
                    </ul>
                </div>
            </nav>