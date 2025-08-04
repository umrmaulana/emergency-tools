<!DOCTYPE html>
<html>

<head>
    <title><?= isset($title) ? $title : 'Dashboard' ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f5f5;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }

        .main-content-area {
            display: flex;
            flex: 1;
        }

        .sidebar {
            width: 220px;
            background: #2c3e50;
            color: #fff;
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            z-index: 2;
        }

        .sidebar .sidebar-header {
            padding: 30px 20px 20px 20px;
            text-align: center;
            border-bottom: 1px solid #34495e;
        }

        .sidebar .sidebar-header img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            margin-bottom: 10px;
            border: 2px solid #fff;
        }

        .sidebar .sidebar-header .username {
            font-size: 17px;
            font-weight: bold;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar ul li {
            border-bottom: 1px solid #34495e;
        }

        .sidebar ul li a,
        .sidebar ul li .dropdown-btn {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 15px 20px;
            font-size: 15px;
            transition: background 0.2s;
        }

        .sidebar ul li a:hover,
        .sidebar ul li .dropdown-btn:hover {
            background: #34495e;
            cursor: pointer;
        }

        .sidebar ul .dropdown-container {
            display: none;
            background: #34495e;
        }

        .sidebar ul .dropdown-container a {
            padding-left: 40px;
        }

        .main {
            margin-left: 220px;
            width: 100%;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: #1976d2;
            color: #fff;
            padding: 15px 30px;
            font-size: 22px;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .footer {
            background: #2c3e50;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            margin-top: auto;
        }

        .content {
            padding: 30px;
            background: #fff;
            flex: 1;
        }

        .logout {
            color: #fff;
            text-decoration: none;
            font-size: 15px;
        }

        .logout:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="main-content-area">
            <nav class="sidebar">
                <div class="sidebar-header">
                    <img src="<?= isset($profile_photo) ? $profile_photo : base_url('assets/img/default-profile.png') ?>"
                        alt="Profile">
                    <div class="username"><?= htmlspecialchars(isset($username) ? $username : 'User') ?></div>
                </div>
                <ul>
                    <li>
                        <a href="<?= site_url('dashboard') ?>"><i class="fa fa-home"></i> Dashboard</a>
                    </li>
                    <li>
                        <div class="dropdown-btn"><i class="fa fa-list"></i> Master <i class="fa fa-caret-down"
                                style="float:right"></i></div>
                        <div class="dropdown-container">
                            <a href="<?= site_url('equipments') ?>">Equipments</a>
                            <a href="<?= site_url('master-equipment') ?>">Master Equipment</a>
                            <a href="<?= site_url('master-checksheet') ?>">Master Checksheet</a>
                        </div>
                    </li>
                    <li>
                        <a href="<?= site_url('location') ?>"><i class="fa fa-map-marker-alt"></i>
                            Location</a>
                    </li>
                    <li>
                        <a href="<?= site_url('report') ?>"><i class="fa fa-cogs"></i> Report</a>
                    </li>
                    <li>
                        <div class="dropdown-btn"><i class="fa fa-cogs"></i> Settings <i class="fa fa-caret-down"
                                style="float:right"></i></div>
                        <div class="dropdown-container">
                            <a href="<?= site_url('settings') ?>">General Settings</a>
                            <a href="<?= site_url('user-management') ?>">User Management</a>
                        </div>
                    </li>
                    <li>
                        <a href="<?= site_url('auth/logout') ?>" class="logout"><i class="fa fa-sign-out-alt"></i>
                            Logout</a>
                    </li>
                </ul>
            </nav>
            <div class="main">
                <div class="header">
                    <span><?= isset($title) ? $title : 'Dashboard' ?></span>
                    <span>
                        <img src="<?= isset($profile_photo) ? $profile_photo : base_url('assets/img/default-profile.png') ?>"
                            alt="Profile"
                            style="width:35px; height:35px; border-radius:50%; margin-right:8px; vertical-align:middle;">
                        <?= htmlspecialchars(isset($username) ? $username : 'User') ?>
                    </span>
                </div>