<?php
require_once 'config/auth.php';
requireLogin();

if (isAdmin()) {
    header('Location: admin/dashboard.php');
    exit();
}

$db = getDB();
$user = getCurrentUser();

$stmt = $db->prepare("SELECT * FROM rooms WHERE id = ?");
$stmt->execute([$user['room_id']]);
$room = $stmt->fetch();

$stmt = $db->prepare("SELECT u.name, u.email, u.phone FROM users u WHERE u.room_id = ? AND u.id != ?");
$stmt->execute([$user['room_id'], $user['id']]);
$roommates = $stmt->fetchAll();

$stmt = $db->prepare("SELECT * FROM outpass_requests WHERE user_id = ? ORDER BY request_date DESC LIMIT 5");
$stmt->execute([$user['id']]);
$recentRequests = $stmt->fetchAll();

$stmt = $db->prepare("SELECT COUNT(*) as count FROM outpass_requests WHERE user_id = ? AND status = 'pending'");
$stmt->execute([$user['id']]);
$pendingCount = $stmt->fetch()['count'];

$stmt = $db->prepare("SELECT * FROM attendance WHERE user_id = ? ORDER BY date DESC LIMIT 7");
$stmt->execute([$user['id']]);
$recentAttendance = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-indigo-600">Hostel Manager</h1>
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
            <h2 class="text-2xl font-bold text-gray-800">Welcome, <?php echo htmlspecialchars($user['name']); ?></h2>
            <p class="text-gray-600 mt-1">Manage your hostel activities and requests</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Room Number</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo $room ? htmlspecialchars($room['room_number']) : 'Not Assigned'; ?></p>
                    </div>
                    <div class="bg-indigo-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Pending Requests</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo $pendingCount; ?></p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Roommates</p>
                        <p class="text-2xl font-bold text-gray-800 mt-1"><?php echo count($roommates); ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">Recent Outpass Requests</h3>
                        <a href="outpass.php" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">View All</a>
                    </div>
                </div>
                <div class="p-6">
                    <?php if (empty($recentRequests)): ?>
                        <p class="text-gray-500 text-center py-8">No outpass requests yet</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($recentRequests as $request): ?>
                                <div class="border border-gray-200 rounded-lg p-4">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="font-medium text-gray-800"><?php echo htmlspecialchars($request['destination']); ?></p>
                                            <p class="text-sm text-gray-600 mt-1"><?php echo date('M d, Y', strtotime($request['out_date'])); ?></p>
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
                                    <p class="text-sm text-gray-600"><?php echo htmlspecialchars(substr($request['reason'], 0, 60)) . (strlen($request['reason']) > 60 ? '...' : ''); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <a href="outpass.php" class="mt-4 block w-full text-center bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                        Request New Outpass
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Room Information</h3>
                </div>
                <div class="p-6">
                    <?php if ($room): ?>
                        <div class="mb-6">
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <p class="text-sm text-gray-600">Room Number</p>
                                    <p class="text-lg font-semibold text-gray-800"><?php echo htmlspecialchars($room['room_number']); ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Floor</p>
                                    <p class="text-lg font-semibold text-gray-800"><?php echo $room['floor']; ?></p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Capacity</p>
                                    <p class="text-lg font-semibold text-gray-800"><?php echo $room['capacity']; ?> Persons</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">Type</p>
                                    <p class="text-lg font-semibold text-gray-800"><?php echo ucfirst($room['room_type']); ?></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <h4 class="font-medium text-gray-800 mb-3">Roommates</h4>
                            <?php if (empty($roommates)): ?>
                                <p class="text-gray-500 text-sm">No roommates assigned</p>
                            <?php else: ?>
                                <div class="space-y-3">
                                    <?php foreach ($roommates as $roommate): ?>
                                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                            <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-medium">
                                                <?php echo strtoupper(substr($roommate['name'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($roommate['name']); ?></p>
                                                <p class="text-xs text-gray-600"><?php echo htmlspecialchars($roommate['email']); ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-gray-500 text-center py-8">No room assigned yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="mt-6 bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Recent Attendance</h3>
            </div>
            <div class="p-6">
                <?php if (empty($recentAttendance)): ?>
                    <p class="text-gray-500 text-center py-8">No attendance records yet</p>
                <?php else: ?>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-3">
                        <?php foreach ($recentAttendance as $att): ?>
                            <div class="text-center p-3 border border-gray-200 rounded-lg">
                                <p class="text-xs text-gray-600 mb-2"><?php echo date('M d', strtotime($att['date'])); ?></p>
                                <div class="w-12 h-12 mx-auto rounded-full flex items-center justify-center
                                    <?php 
                                        if ($att['status'] === 'present') echo 'bg-green-100 text-green-700';
                                        elseif ($att['status'] === 'absent') echo 'bg-red-100 text-red-700';
                                        else echo 'bg-yellow-100 text-yellow-700';
                                    ?>">
                                    <?php echo strtoupper(substr($att['status'], 0, 1)); ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>