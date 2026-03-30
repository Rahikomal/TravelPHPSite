<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM bookings WHERE user_id = :user_id ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();

$bookings = $stmt->fetchAll();

$pageTitle = "My Bookings - Wandera";
include 'includes/header.php';
?>

<main class="pt-[120px] pb-20 bg-gray-50/30">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="flex flex-col md:flex-row gap-8 mb-12 items-end justify-between">
            <div>
                <h1 class="text-4xl font-display font-bold text-black mb-2">My Bookings</h1>
                <p class="text-gray-500 font-medium">Manage your upcoming and past travel experiences.</p>
            </div>
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                <div class="w-10 h-10 bg-[#f8d03f]/20 rounded-full flex items-center justify-center">
                    <i data-lucide="user" class="w-5 h-5 text-black"></i>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-bold uppercase tracking-widest">Account</p>
                    <p class="font-bold text-sm"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                </div>
            </div>
        </div>

        <?php if (count($bookings) > 0): ?>
            <div class="space-y-6">
                <?php foreach ($bookings as $booking): ?>
                    <div class="bg-white rounded-[32px] overflow-hidden border border-gray-100 shadow-sm hover:shadow-md transition-all group">
                        <div class="flex flex-col lg:flex-row">
                            <!-- Left: Status Overlay -->
                            <div class="w-full lg:w-72 h-48 lg:h-64 relative bg-gray-200">
                                <?php
                                $trip_images = [
                                    1 => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800',
                                    2 => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800',
                                    3 => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800',
                                    4 => 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800',
                                    5 => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=800',
                                    6 => 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=800',
                                ];
                                $img = isset($trip_images[$booking['trip_id']]) ? $trip_images[$booking['trip_id']] : 'https://images.unsplash.com/photo-1524661135-423995f22d0b?q=80&w=800';
                                ?>
                                <img src="<?php echo $img; ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Trip">
                                <div class="absolute top-4 left-4">
                                    <span class="px-4 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-[11px] font-bold uppercase tracking-wider text-black shadow-sm">
                                        <?php echo htmlspecialchars($booking['status']); ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Right: Content -->
                            <div class="flex-1 p-8 flex flex-col justify-between">
                                <div>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">Reference: #WN-<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></p>
                                        <p class="text-xs font-medium text-gray-400 italic">Booked on <?php echo date('M d, Y', strtotime($booking['created_at'])); ?></p>
                                    </div>
                                    <h3 class="text-2xl font-display font-bold text-black mb-4"><?php echo htmlspecialchars($booking['trip_title']); ?></h3>
                                    
                                    <div class="grid grid-cols-2 lg:grid-cols-3 gap-6">
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Departure</p>
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="calendar" class="w-4 h-4 text-[#f8d03f]"></i>
                                                <span class="font-bold text-sm text-gray-800"><?php echo date('M d, Y', strtotime($booking['booking_date'])); ?></span>
                                            </div>
                                        </div>
                                        <div>
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Passenger</p>
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="user" class="w-4 h-4 text-[#f8d03f]"></i>
                                                <span class="font-bold text-sm text-gray-800"><?php echo htmlspecialchars($booking['passenger_name']); ?></span>
                                            </div>
                                        </div>
                                        <div class="hidden lg:block">
                                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-1">Total Paid</p>
                                            <div class="flex items-center gap-2">
                                                <i data-lucide="banknote" class="w-4 h-4 text-[#f8d03f]"></i>
                                                <span class="font-bold text-sm text-gray-800">₹<?php echo number_format($booking['trip_price']); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-8 pt-6 border-t border-gray-100 flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <a href="confirmation.php?id=<?php echo $booking['id']; ?>" class="text-sm font-bold text-black border-b-2 border-[#f8d03f] hover:text-primary transition-all pb-0.5">View Digital Ticket</a>
                                        <a href="#" class="text-sm font-bold text-gray-400 hover:text-black transition-all">Support Help</a>
                                    </div>
                                    <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full border border-gray-100">
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                        <span class="text-[11px] font-bold text-gray-600 uppercase tracking-tighter">Verified Booking</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-[40px] p-20 text-center border border-gray-100 shadow-sm">
                <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-8">
                    <i data-lucide="plane-landing" class="w-12 h-12 text-gray-300"></i>
                </div>
                <h2 class="text-3xl font-display font-bold mb-4">No bookings found</h2>
                <p class="text-gray-500 mb-10 max-w-sm mx-auto">It looks like you haven't booked any adventures yet. Time to explore the world!</p>
                <a href="index.php" class="bg-black text-white px-10 py-5 rounded-full font-bold text-lg shadow-xl hover:scale-105 transition-transform inline-flex items-center gap-3">
                    Discover Destinations <i data-lucide="arrow-right" class="w-5 h-5 text-[#f8d03f]"></i>
                </a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
