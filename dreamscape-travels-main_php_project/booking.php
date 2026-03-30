<?php
session_start();
require_once 'config/database.php';

// Reuse trip data (In a real app, this would be in the database)
$tripId = isset($_GET['id']) ? (int)$_GET['id'] : 1;

$tripData = [
  1 => ['title' => 'Goa Beach Retreat & Historic Churches', 'sale_price' => 38500, 'image' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800'],
  2 => ['title' => 'Kerala Backwaters & Munnar Hills', 'sale_price' => 45000, 'image' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800'],
  3 => ['title' => 'Rajasthan Royal Forts & Desert Safari', 'sale_price' => 52500, 'image' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800'],
  4 => ['title' => 'Ladakh Monasteries & Pangong Lake', 'sale_price' => 59500, 'image' => 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800'],
  5 => ['title' => 'Himachal Snow Peaks & Valley Tour', 'sale_price' => 59500, 'image' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=800'],
  6 => ['title' => 'Golden Triangle: Delhi, Agra & Jaipur', 'sale_price' => 45000, 'image' => 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=800'],
];

$currentTrip = isset($tripData[$tripId]) ? $tripData[$tripId] : $tripData[1];

if (!isset($_SESSION['user_id'])) {
    // Redirect to index with login trigger would be better, 
    // but for now let's just show a "Please Login" page that triggers the modal.
    $pageTitle = "Login Required - Wandera";
    include 'includes/header.php';
    echo '<main class="pt-[150px] pb-20 text-center">
            <div class="container mx-auto px-4">
                <i data-lucide="lock" class="w-16 h-16 mx-auto mb-6 text-gray-300"></i>
                <h1 class="text-3xl font-display font-bold mb-4">Login Required</h1>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">Please log in to your account to proceed with the booking. Your dream vacation is just a few steps away!</p>
                <button onclick="openAuthModal(\'login\')" class="bg-black text-white px-10 py-4 rounded-full font-bold text-lg shadow-xl hover:scale-105 transition-transform">Log In Now</button>
            </div>
          </main>';
    include 'includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    
    $passenger_name = $_POST['passenger_name'];
    $passenger_email = $_POST['passenger_email'];
    $passenger_phone = $_POST['passenger_phone'];
    $booking_date = $_POST['booking_date'];
    
    $query = "INSERT INTO bookings (user_id, trip_id, trip_title, trip_price, passenger_name, passenger_email, passenger_phone, booking_date) 
              VALUES (:user_id, :trip_id, :trip_title, :trip_price, :p_name, :p_email, :p_phone, :b_date)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $_SESSION['user_id']);
    $stmt->bindParam(':trip_id', $tripId);
    $stmt->bindParam(':trip_title', $currentTrip['title']);
    $stmt->bindParam(':trip_price', $currentTrip['sale_price']);
    $stmt->bindParam(':p_name', $passenger_name);
    $stmt->bindParam(':p_email', $passenger_email);
    $stmt->bindParam(':p_phone', $passenger_phone);
    $stmt->bindParam(':b_date', $booking_date);
    
    if ($stmt->execute()) {
        $bookingId = $db->lastInsertId();
        header("Location: confirmation.php?id=" . $bookingId);
        exit;
    }
}

$pageTitle = "Book Your Trip - " . $currentTrip['title'];
include 'includes/header.php';
?>

<main class="pt-[120px] pb-20 bg-gray-50/50">
    <div class="container mx-auto px-4 max-w-5xl">
        <div class="flex flex-col lg:flex-row gap-8">
            
            <!-- Booking Form -->
            <div class="flex-1">
                <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100">
                    <h1 class="text-2xl font-display font-bold mb-8">Passenger Details</h1>
                    
                    <form method="POST" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="passenger_name" value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required class="w-full h-14 px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none transition-all" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="passenger_email" value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" required class="w-full h-14 px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none transition-all" />
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="passenger_phone" placeholder="+91 0000000000" required class="w-full h-14 px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none transition-all" />
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Departure Date</label>
                                <input type="date" name="booking_date" required min="<?php echo date('Y-m-d'); ?>" class="w-full h-14 px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none transition-all" />
                            </div>
                        </div>

                        <div class="pt-6 border-t border-gray-100">
                            <h3 class="font-bold mb-4 text-gray-800">Travel Preferences (Optional)</h3>
                            <textarea placeholder="e.g. Dietary requirements, room preferences..." class="w-full p-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none transition-all h-32"></textarea>
                        </div>

                        <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100 space-y-3">
                            <div class="flex items-center gap-3 text-blue-700 font-semibold">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                                Professional Travel Insurance
                            </div>
                            <p class="text-xs text-blue-600/80 leading-relaxed font-medium">Protect your trip from unexpected cancellation, medical emergencies, and travel delays. Highly recommended for international travelers.</p>
                            <label class="flex items-center gap-3 cursor-pointer group mt-2">
                                <input type="checkbox" class="w-5 h-5 rounded border-blue-200 text-blue-600 focus:ring-blue-600 accent-blue-600" checked />
                                <span class="text-sm font-bold text-blue-700">Add Travel Flex for ₹4,999 /pp</span>
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-[#1a1a1a] text-white py-5 rounded-full font-bold text-lg shadow-xl hover:bg-black transition-all active:scale-[0.98] mt-8">
                            Confirm Booking
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Summary Sidebar -->
            <div class="w-full lg:w-[380px]">
                <div class="sticky top-[110px] space-y-6">
                    <div class="bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                        <div class="h-48 overflow-hidden">
                            <img src="<?php echo $currentTrip['image']; ?>" class="w-full h-full object-cover" alt="Trip" />
                        </div>
                        <div class="p-6">
                            <span class="text-[10px] font-bold uppercase tracking-widest text-[#f8d03f] bg-black px-2 py-1 rounded inline-block mb-3">Top Rated</span>
                            <h2 class="text-xl font-display font-bold mb-2"><?php echo htmlspecialchars($currentTrip['title']); ?></h2>
                            <p class="text-sm text-gray-500 flex items-center gap-2 mb-6">
                                <i data-lucide="calendar" class="w-4 h-4"></i> Selected Dates
                            </p>
                            
                            <div class="space-y-3 pt-6 border-t border-gray-100">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Trip cost</span>
                                    <span class="font-bold">₹<?php echo number_format($currentTrip['sale_price']); ?></span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Taxes & Fees</span>
                                    <span class="font-bold">Included</span>
                                </div>
                                <div class="flex justify-between pt-4 border-t border-gray-100 mt-2">
                                    <span class="text-lg font-display font-bold">Total Price</span>
                                    <span class="text-2xl font-display font-extrabold text-[#1a1a1a]">₹<?php echo number_format($currentTrip['sale_price']); ?></span>
                                </div>
                                <p class="text-[11px] text-gray-400 text-right font-medium">All prices include GST</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#f8d03f] rounded-2xl p-6 flex items-start gap-4">
                        <i data-lucide="award" class="w-8 h-8 text-black shrink-0"></i>
                        <div>
                            <h4 class="font-bold text-black text-sm mb-1">Price Match Guarantee</h4>
                            <p class="text-xs text-black/70 font-medium">Found a cheaper price elsewhere? We'll match it and give you an extra 5% discount.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
