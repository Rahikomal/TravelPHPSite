<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$bookingId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM bookings WHERE id = :id AND user_id = :user_id";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $bookingId);
$stmt->bindParam(':user_id', $_SESSION['user_id']);
$stmt->execute();

if ($stmt->rowCount() === 0) {
    header("Location: my-bookings.php");
    exit;
}

$booking = $stmt->fetch();

$pageTitle = "Booking Details - Wandera";
include 'includes/header.php';
?>

<main class="pt-[100px] pb-32 bg-gray-50/20">
    <div class="container mx-auto px-4 max-w-4xl">
        
        <!-- Back Link -->
        <a href="my-bookings.php" class="inline-flex items-center gap-2 text-sm font-bold text-gray-400 hover:text-black transition-colors mb-8 group">
            <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-1 transition-transform"></i>
            Back to My Bookings
        </a>

        <div class="bg-white rounded-[40px] shadow-2xl border border-gray-100 overflow-hidden">
            
            <!-- Header Section -->
            <div class="bg-[#1a1a1a] p-10 text-white relative">
                <div class="absolute top-0 right-0 p-10 opacity-10">
                    <i data-lucide="plane" class="w-32 h-32 rotate-12"></i>
                </div>
                <div class="relative z-10">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div>
                            <span class="px-4 py-1.5 rounded-full bg-[#f8d03f] text-black text-[11px] font-bold uppercase tracking-wider mb-4 inline-block">
                                <?php echo htmlspecialchars($booking['status']); ?>
                            </span>
                            <h1 class="text-3xl md:text-4xl font-display font-bold mb-2"><?php echo htmlspecialchars($booking['trip_title']); ?></h1>
                            <p class="text-gray-400 font-medium">Digital Ticket & Booking Information</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[11px] uppercase tracking-widest text-[#f8d03f] font-bold mb-1">Booking Reference</p>
                            <p class="text-3xl font-display font-black">#WN-<?php echo str_pad($booking['id'], 5, '0', STR_PAD_LEFT); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="p-10">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                    
                    <!-- Main Details -->
                    <div class="lg:col-span-2 space-y-10">
                        
                        <!-- Travel Info -->
                        <div>
                            <h3 class="text-lg font-display font-bold mb-6 flex items-center gap-3">
                                <i data-lucide="compass" class="w-5 h-5 text-[#f8d03f]"></i>
                                Travel Information
                            </h3>
                            <div class="grid grid-cols-2 gap-8 bg-gray-50 rounded-3xl p-8 border border-gray-100">
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Departure Date</p>
                                    <p class="text-lg font-bold text-black"><?php echo date('F d, Y', strtotime($booking['booking_date'])); ?></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Return Date</p>
                                    <p class="text-lg font-bold text-black"><?php echo date('F d, Y', strtotime($booking['booking_date'] . ' + 5 days')); ?></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Destinations</p>
                                    <p class="text-lg font-bold text-black"><?php echo explode(' ', htmlspecialchars($booking['trip_title']))[0]; ?></p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mb-2">Trip Duration</p>
                                    <p class="text-lg font-bold text-black">6 Days / 5 Nights</p>
                                </div>
                            </div>
                        </div>

                        <!-- Passenger Info -->
                        <div>
                            <h3 class="text-lg font-display font-bold mb-6 flex items-center gap-3">
                                <i data-lucide="user" class="w-5 h-5 text-[#f8d03f]"></i>
                                Passenger Details
                            </h3>
                            <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm space-y-6">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-500">Lead Passenger</span>
                                    <span class="font-bold text-black"><?php echo htmlspecialchars($booking['passenger_name']); ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-500">Contact Email</span>
                                    <span class="font-bold text-black"><?php echo htmlspecialchars($booking['passenger_email']); ?></span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-gray-500">Phone Number</span>
                                    <span class="font-bold text-black"><?php echo htmlspecialchars($booking['passenger_phone']); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Status Timeline -->
                        <div>
                            <h3 class="text-lg font-display font-bold mb-6 flex items-center gap-3">
                                <i data-lucide="activity" class="w-5 h-5 text-[#f8d03f]"></i>
                                Booking Status
                            </h3>
                            <div class="relative pl-8 space-y-10 before:absolute before:left-3 before:top-2 before:bottom-2 before:w-px before:bg-gray-100">
                                <div class="relative">
                                    <div class="absolute -left-[25px] top-1 w-3 h-3 rounded-full bg-green-500 shadow-[0_0_0_4px_rgba(34,197,94,0.1)]"></div>
                                    <div>
                                        <p class="text-sm font-bold text-black">Booking Confirmed</p>
                                        <p class="text-xs text-gray-400">Successfully received and processed by our system.</p>
                                    </div>
                                </div>
                                <div class="relative">
                                    <div class="absolute -left-[25px] top-1 w-3 h-3 rounded-full bg-gray-200"></div>
                                    <div>
                                        <p class="text-sm font-bold text-gray-400">Documents Preparation</p>
                                        <p class="text-xs text-gray-400 italic">Expected within 48 hours of departure.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar: Price & Actions -->
                    <div class="space-y-6">
                        <div class="bg-gray-50 rounded-[32px] p-8 border border-gray-100">
                            <h3 class="text-sm font-bold uppercase tracking-widest text-gray-400 mb-6">Payment Summary</h3>
                            <div class="space-y-4 mb-8">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Base Price</span>
                                    <span class="font-bold">₹<?php echo number_format($booking['trip_price'] * 0.82); ?></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">GST (18%)</span>
                                    <span class="font-bold">₹<?php echo number_format($booking['trip_price'] * 0.18); ?></span>
                                </div>
                                <div class="pt-4 border-t border-gray-200 mt-4 flex justify-between items-center">
                                    <span class="font-display font-bold">Total Paid</span>
                                    <span class="text-2xl font-display font-black">₹<?php echo number_format($booking['trip_price']); ?></span>
                                </div>
                            </div>
                            <div class="bg-white p-4 rounded-2xl border border-gray-100 text-center">
                                <p class="text-[10px] font-bold text-green-500 uppercase flex items-center justify-center gap-1">
                                    <i data-lucide="shield-check" class="w-3 h-3"></i> Fully Paid
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <button onclick="window.print()" class="w-full bg-black text-white py-4 rounded-full font-bold shadow-lg hover:scale-[1.02] transition-transform flex items-center justify-center gap-3">
                                <i data-lucide="download" class="w-5 h-5"></i> Download PDF
                            </button>
                            <a href="mailto:help@wandera.com?subject=Booking #WN-<?php echo $booking['id']; ?>" class="w-full bg-white border-2 border-gray-100 text-black py-4 rounded-full font-bold hover:border-black transition-all flex items-center justify-center gap-3">
                                <i data-lucide="mail" class="w-5 h-5"></i> Contact Support
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer Help -->
            <div class="bg-gray-50/50 border-t border-gray-100 p-8 text-center text-gray-400 text-xs">
                <p>Purchased through Wandera Travel India. For cancellations, please refer to our <a href="#" class="underline font-bold">Policy</a>.</p>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
