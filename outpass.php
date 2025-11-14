<?php
require_once 'config/auth.php';
requireLogin();

if (isAdmin()) {
    header('Location: admin/dashboard.php');
    exit();
}

$db = getDB();
$user = getCurrentUser();

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reason = $_POST['reason'] ?? '';
    $destination = $_POST['destination'] ?? '';
    $outDate = $_POST['out_date'] ?? '';
    $outTime = $_POST['out_time'] ?? '';
    $returnDate = $_POST['return_date'] ?? '';
    $returnTime = $_POST['return_time'] ?? '';
    
    if (empty($reason) || empty($destination) || empty($outDate) || empty($outTime) || empty($returnDate) || empty($returnTime)) {
        $error = 'Please fill all fields';
    } elseif (strtotime($outDate) < strtotime(date('Y-m-d'))) {
        $error = 'Out date cannot be in the past';
    } elseif (strtotime($returnDate . ' ' . $returnTime) <= strtotime($outDate . ' ' . $outTime)) {
        $error = 'Return date must be after out date';
    } else {
        $stmt = $db->prepare("INSERT INTO outpass_requests (user_id, reason, destination, out_date, out_time, return_date, return_time) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$user['id'], $reason, $destination, $outDate, $outTime, $returnDate, $returnTime])) {
            $success = 'Outpass request submitted successfully';
        } else {
            $error = 'Failed to submit request';
        }
    }
}

$stmt = $db->prepare("SELECT * FROM outpass_requests WHERE user_id = ? ORDER BY request_date DESC");
$stmt->execute([$user['id']]);
$requests = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Outpass Requests - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-bold text-indigo-600">Hostel Manager</h1>
                    <a href="dashboard.php" class="text-gray-700 hover:text-indigo-600">Dashboard</a>
                    <a href="outpass.php" class="text-indigo-600 font-medium">Outpass</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700"><?php echo htmlspecialchars($user['name']); ?></span>
                    <a href="logout.php" class="text-red-600 hover:text-red-700 font-medium">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Outpass Management</h2>
            <p class="text-gray-600 mt-1">Request permission to leave the hostel</p>
        </div>

        <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
            <?php echo htmlspecialchars($success); ?>
        </div>
        <?php endif; ?>

        <?php if ($error): ?>
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-6">New Outpass Request</h3>
                    
                    <form method="POST" action="" class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Destination</label>
                            <input type="text" name="destination" required
                                   class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Reason</label>
                            <textarea name="reason" rows="3" required
                                      class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Out Date</label>
                                <input type="date" name="out_date" required
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Out Time</label>
                                <input type="time" name="out_time" required
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Return Date</label>
                                <input type="date" name="return_date" required
                                       min="<?php echo date('Y-m-d'); ?>"
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Return Time</label>
                                <input type="time" name="return_time" required
                                       class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                        </div>

                        <button type="submit" 
                                class="w-full bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 transition">
                            Submit Request
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b">
                        <h3 class="text-lg font-semibold text-gray-800">Your Requests</h3>
                    </div>
                    <div class="p-6">
                        <?php if (empty($requests)): ?>
                            <p class="text-gray-500 text-center py-12">No outpass requests yet</p>
                        <?php else: ?>
                            <div class="space-y-4">
                                <?php foreach ($requests as $request): ?>
                                    <div class="border border-gray-200 rounded-lg p-4 hover:border-indigo-300 transition">
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h4 class="font-semibold text-gray-800"><?php echo htmlspecialchars($request['destination']); ?></h4>
                                                <p class="text-sm text-gray-600 mt-1">Requested on <?php echo date('M d, Y', strtotime($request['request_date'])); ?></p>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-xs font-medium
                                                <?php 
                                                    if ($request['status'] === 'approved') echo 'bg-green-100 text-green-700';
                                                    elseif ($request['status'] === 'rejected') echo 'bg-red-100 text-red-700';
                                                    else echo 'bg-yellow-100 text-yellow-700';
                                                ?>">
                                                <?php echo ucfirst($request['status']); ?>
                                            </span>
                                        </div>

                                        <p class="text-sm text-gray-700 mb-3"><?php echo htmlspecialchars($request['reason']); ?></p>

                                        <div class="grid grid-cols-2 gap-4 text-sm">
                                            <div>
                                                <p class="text-gray-600">Out Time</p>
                                                <p class="font-medium text-gray-800">
                                                    <?php echo date('M d, Y h:i A', strtotime($request['out_date'] . ' ' . $request['out_time'])); ?>
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-gray-600">Return Time</p>
                                                <p class="font-medium text-gray-800">
                                                    <?php echo date('M d, Y h:i A', strtotime($request['return_date'] . ' ' . $request['return_time'])); ?>
                                                </p>
                                            </div>
                                        </div>

                                        <?php if ($request['admin_remarks']): ?>
                                            <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                                <p class="text-xs text-gray-600 mb-1">Admin Remarks</p>
                                                <p class="text-sm text-gray-800"><?php echo htmlspecialchars($request['admin_remarks']); ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>