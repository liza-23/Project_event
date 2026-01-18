<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../CSS/adminDashboard.css">
    <link rel="stylesheet" href="../../Shared/CSS/navbar.css">
    
    
</head>
<body>
    
    <?php include '../../Shared/HTML/navbar.php'; ?>

    <div class="dashboard-container">
        
        <div class="dashboard-head-card">
            <div class="title-section">
                <h2>Event Management</h2>
                <p>Manage your upcoming events effortlessly.</p>
            </div>
            <a href="addEvent.php" class="btn-add-new">
                <span>+</span> Post New Event
            </a>
        </div>
        
        <div class="table-card">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="40%">Event Details</th>
                        <th width="20%">Date</th>
                        <th width="15%">Price</th>
                        <th width="15%" style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>