<?php
require_once('config.php');

// Simple authentication check
if(!isset($_SESSION['userdata']['id'])){
    echo "<h1 style='text-align:center; margin-top:50px;'>Login Required</h1> <p style='text-align:center;'><a href='".base_url."admin/login.php'>Please Login to access this page.</a></p>";
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : '';
if(empty($id)){
    echo "<h1 style='text-align:center; margin-top:50px;'>Invalid Request</h1>";
    exit;
}

$user_id = $_SESSION['userdata']['id'];
$login_type = $_SESSION['userdata']['login_type'];

// Fetch reservation details using prepared statement
$stmt = $conn->prepare("SELECT * FROM reservations WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$qry = $stmt->get_result();

if($qry->num_rows <= 0){
    echo "<h1 style='text-align:center; margin-top:50px;'>Reservation Not Found</h1>";
    exit;
}

$row = $qry->fetch_assoc();

// OWNERSHIP CHECK (RLS)
if($login_type != 1){ // If not Admin
    $user_type = ($login_type == 3) ? 1 : 2;
    if($row['user_id'] != $user_id || $row['user_type'] != $user_type){
        echo "<h1 style='text-align:center; color: #dc3545; margin-top:50px;'>Access Denied</h1> <p style='text-align:center;'>You are not authorized to view this receipt.</p>";
        exit;
    }
}

// Fetch Items using prepared statement
$items_stmt = $conn->prepare("SELECT CONCAT(c.name, ' (', i.LabID, ')') as item_info, i.LabID FROM item_list i INNER JOIN category_list c ON i.category_id = c.id WHERE i.id IN (SELECT item_id FROM reservation_items WHERE reservation_id = ?)");
$items_stmt->bind_param('i', $id);
$items_stmt->execute();
$items_qry = $items_stmt->get_result();
$item_list = [];
while($it = $items_qry->fetch_assoc()) $item_list[] = $it['item_info'];

// Fetch User Info
// Fetch User Info using prepared statement
if($row['user_type'] == 1){
    $u_stmt = $conn->prepare("SELECT full_name as name, lrn as id_num FROM students WHERE id = ?");
} else {
    $u_stmt = $conn->prepare("SELECT full_name as name, teacher_level as id_num FROM faculty WHERE id = ?");
}
$u_stmt->bind_param('i', $row['user_id']);
$u_stmt->execute();
$u_qry = $u_stmt->get_result();
$user = $u_qry->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Receipt #<?php echo esc($id) ?></title>
    <!-- Google Font: Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo base_url ?>plugins/fontawesome-free/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; background: #f4f6f9; color: #333; margin: 0; padding: 20px; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .receipt-card { background: #fff; width: 100%; max-width: 500px; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); border: 1px solid rgba(0,0,0,0.05); position: relative; overflow: hidden; }
        .receipt-card::before { content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 6px; background: linear-gradient(90deg, #a855f7, #6366f1); }
        .header { text-align: center; margin-bottom: 30px; }
        .header h2 { margin: 10px 0 5px; color: #6366f1; letter-spacing: 1px; font-weight: 700; }
        .header p { margin: 0; font-size: 0.9rem; color: #6c757d; }
        .row-item { display: flex; justify-content: space-between; padding: 12px 0; border-bottom: 1px dashed #eee; }
        .row-item:last-of-type { border-bottom: none; }
        .label { font-weight: 600; color: #4b5563; font-size: 0.95rem; }
        .value { color: #1f2937; font-size: 0.95rem; text-align: right; }
        .items-list { background: #f9fbfc; padding: 15px; border-radius: 12px; margin-top: 20px; border: 1px solid #edf2f7; }
        .status-badge { display: inline-block; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .pending { background: #fff7ed; color: #c2410c; }
        .approved { background: #f0fdf4; color: #15803d; }
        .returned { background: #f5f3ff; color: #6d28d9; }
        .cancelled { background: #fef2f2; color: #b91c1c; }
        .footer { margin-top: 30px; text-align: center; font-size: 0.85rem; color: #9ca3af; }
        .print-btn { margin-top: 20px; width: 100%; padding: 12px; background: #6366f1; color: #fff; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: 0.3s; }
        .print-btn:hover { filter: brightness(1.1); transform: translateY(-1px); }
        @media print { .print-btn { display: none; } body { background: #fff; padding: 0; } .receipt-card { box-shadow: none; border: none; max-width: 100%; width: 100%; border-radius: 0; } }
    </style>
</head>
<body>
    <div class="receipt-card">
        <div class="header">
            <i class="fas fa-receipt fa-3x" style="color: #6366f1; margin-bottom: 15px;"></i>
            <h2>IBS RESERVATION</h2>
            <p>Reservation Receipt #<?php echo esc(str_pad($id, 5, "0", STR_PAD_LEFT)) ?></p>
        </div>

        <div class="row-item">
            <span class="label">Date Generated</span>
            <span class="value"><?php echo date("M d, Y h:i A") ?></span>
        </div>
        <div class="row-item">
            <span class="label">User Name</span>
            <span class="value"><?php echo esc($user['name']) ?></span>
        </div>
        <div class="row-item">
            <span class="label">User ID / LRN</span>
            <span class="value"><?php echo esc($user['id_num']) ?></span>
        </div>
        <div class="row-item">
            <span class="label">Scheduled For</span>
            <span class="value"><?php echo date("M d, Y h:i A", strtotime($row['date_time'])) ?></span>
        </div>
        <div class="row-item">
            <span class="label">Current Status</span>
            <span class="value">
                <?php
                switch($row['status']){
                    case 0: echo '<span class="status-badge pending">Pending</span>'; break;
                    case 2: echo '<span class="status-badge approved">Approved</span>'; break;
                    case 3: echo '<span class="status-badge returned">Returned</span>'; break;
                    case 4: echo '<span class="status-badge cancelled">Cancelled</span>'; break;
                    default: echo '<span class="status-badge">Unknown</span>'; break;
                }
                ?>
            </span>
        </div>

        <div class="items-list">
            <div class="label" style="margin-bottom: 10px;">Requested Items:</div>
            <div class="value" style="text-align: left; opacity: 0.8; font-size: 0.9rem;">
                <?php 
                $safe_items = array_map('esc', $item_list);
                echo implode('<br>', $safe_items);
                ?>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for using the Inventory Borrowing System (IBS).<br>Please show this receipt to the administrator upon pickup.</p>
        </div>

        <button class="print-btn" onclick="window.print()"><i class="fas fa-print mr-2"></i> Print Receipt</button>
    </div>
</body>
</html>
