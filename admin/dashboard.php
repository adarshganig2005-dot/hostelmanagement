<?php
require_once '../config/auth.php';
requireLogin();
requireAdmin();

$db = getDB();

$stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$totalStudents = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM rooms");
$totalRooms = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM outpass_requests WHERE status = 'pending'");
$pendingRequests = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM outpass_requests WHERE status = 'approved' AND out_date = CURDATE()");
$studentsOut = $stmt->fetch()['count'];

$stmt = $db->query("SELECT op.*, u.name, u.email FROM outpass_requests op JOIN users u ON op.user_id = u.id WHERE op.status = 'pending' ORDER BY op.request_date DESC LIMIT 5");
$recentRequests = $stmt->fetchAll();

$stmt = $db->query("SELECT r.*, (SELECT COUNT(*) FROM users WHERE room_id = r.id) as occupied FROM rooms ORDER BY r.room_number");
$rooms = $stmt->fetchAll();

$stmt = $db->query("SELECT u.name, COUNT(a.id) as absent_count FROM users u LEFT JOIN attendance a ON u.id = a.user_id AND a.status = 'absent' AND a.date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) WHERE u.role = 'student' GROUP BY u.id HAVING absent_count > 0 ORDER BY absent_count DESC LIMIT 5");
$frequentAbsentees = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-8">
                    <h1 class="text-xl font-bold text-indigo-600">Admin Panel</h1>
                    <a href="dashboard.php" class="text-indigo-600 font-medium">Dashboard</a>
                    <a href="students.php" class="text-gray-700 hover:text-indigo-600">Students</a>
                    <a href="rooms.php" class="text-gray-700 hover:text-indigo-600">Rooms</a>
                    <a href="outpass-requests.php" class="text-gray-700 hover:text-indigo-600">Outpass</a>
                    <a href="attendance.php" class="text-gray-700 hover:text-indigo-600">Attendance</a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Admin</span>
                    <a href="../logout.php" class="text-red-600 hover:text-red-700 font-medium">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
            <p class="text-gray-600 mt-1">Monitor and manage hostel operations</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Students</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $totalStudents; ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Total Rooms</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $totalRooms; ?></p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Pending Requests</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $pendingRequests; ?></p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">Students Out</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1"><?php echo $studentsOut; ?></p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-gray-800">Pending Outpass Requests</h3>
                        <a href="outpass-requests.php" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium">View All</a>
                    </div>
                </div>
                <div class="p-6">
                    <?php if (empty($recentRequests)): ?>
                        <p class="text-gray-500 text-center py-8">No pending requests</p>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach ($recentRequests as $request): ?>
                                <div class="border border-gray-200 rounded-lg p-4 hover:border-indigo-300 transition">
                                    <div class="flex justify-between items-start mb-2">
                                        <div>
                                            <p class="font-medium text-gray-800"><?php echo htmlspecialchars($request['name']); ?></p>
                                            <p class="text-sm text-gray-600"><?php echo htmlspecialchars($request['destination']); ?></p>
                                        </div>
                                        <span class="text-xs text-gray-500"><?php echo date('M d', strtotime($request['request_date'])); ?></span>
                                    </div>
                                    <p class="text-sm text-gray-700 mb-3"><?php echo htmlspecialchars(substr($request['reason'], 0, 80)) . (strlen($request['reason']) > 80 ? '...' : ''); ?></p>
                                    <div class="flex space-x-2">
                                        <a href="outpass-requests.php?id=<?php echo $request['id']; ?>" 
                                           class="text-sm bg-indigo-600 text-white px-4 py-1 rounded hover:bg-indigo-700">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow">
                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-800">Room Occupancy</h3>
                </div>
                <div class="p-6">
                    <div class="space-y-3">
                        <?php foreach (array_slice($rooms, 0, 6) as $room): ?>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-800">Room <?php echo htmlspecialchars($room['room_number']); ?></p>
                                    <p class="text-sm text-gray-600">Floor <?php echo $room['floor']; ?> - <?php echo ucfirst($room['room_type']); ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-medium text-gray-800"><?php echo $room['occupied']; ?> / <?php echo $room['capacity']; ?></p>
                                    <div class="w-24 bg-gray-200 rounded-full h-2 mt-1">
                                        <div class="bg-indigo-600 h-2 rounded-full" 
                                             style="width: <?php echo ($room['capacity'] > 0) ? ($room['occupied'] / $room['capacity'] * 100) : 0; ?>%"></div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <a href="rooms.php" class="mt-4 block text-center text-indigo-600 hover:text-indigo-700 font-medium">
                        View All Rooms
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Frequent Absentees (Last 7 Days)</h3>
            </div>
            <div class="p-6">
                <?php if (empty($frequentAbsentees)): ?>
                    <p class="text-gray-500 text-center py-8">No absentees in the last 7 days</p>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                        <?php foreach ($frequentAbsentees as $student): ?>
                            <div class="text-center p-4 border border-gray-200 rounded-lg">
                                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <span class="text-2xl font-bold text-red-600"><?php echo $student['absent_count']; ?></span>
                                </div>
                                <p class="font-medium text-gray-800"><?php echo htmlspecialchars($student['name']); ?></p>
                                <p class="text-xs text-gray-600 mt-1"><?php echo $student['absent_count']; ?> absent days</p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>