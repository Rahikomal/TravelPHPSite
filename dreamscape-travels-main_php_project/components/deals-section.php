<?php
require_once __DIR__ . '/../config/database.php';
require_once 'destination-card.php';

$deals = [];
$database = new Database();
$db = $database->getConnection();

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM deals ORDER BY id ASC LIMIT 6");
        $deals = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Fallback below
    }
}

if (empty($deals)) {
    $deals = [
      [
        'id' => 1,
        'image_url' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800&auto=format&fit=crop',
        'country' => 'Goa',
        'title' => 'Goa Beach Retreat & Historic Churches',
        'duration' => '5 days',
        'rating' => 4.8,
        'original_price' => 55000,
        'sale_price' => 38500,
        'is_flash_sale' => true,
      ],
      [
        'id' => 2,
        'image_url' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800&auto=format&fit=crop',
        'country' => 'Kerala',
        'title' => 'Kerala Backwaters & Munnar Hills',
        'duration' => '7 days',
        'rating' => 4.9,
        'original_price' => 65000,
        'sale_price' => 45000,
        'is_flash_sale' => true,
      ],
      [
        'id' => 3,
        'image_url' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800&auto=format&fit=crop',
        'country' => 'Rajasthan',
        'title' => 'Rajasthan Royal Forts & Desert Safari',
        'duration' => '9 days',
        'rating' => 4.7,
        'original_price' => 75000,
        'sale_price' => 52500,
        'is_flash_sale' => true,
      ],
      [
        'id' => 4,
        'image_url' => 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800',
        'country' => 'Ladakh',
        'title' => 'Ladakh Monasteries & Pangong Lake',
        'duration' => '8 days',
        'rating' => 4.6,
        'original_price' => 85000,
        'sale_price' => 59500,
        'is_flash_sale' => false,
      ],
      [
        'id' => 5,
        'image_url' => 'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?q=80&w=800&auto=format&fit=crop',
        'country' => 'Himachal Pradesh',
        'title' => 'Himachal Snow Peaks & Valley Tour',
        'duration' => '10 days',
        'rating' => 4.9,
        'original_price' => 82000,
        'sale_price' => 59500,
        'is_flash_sale' => false,
      ],
      [
        'id' => 6,
        'image_url' => 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=800',
        'country' => 'India',
        'title' => 'Golden Triangle: Delhi, Agra & Jaipur',
        'duration' => '8 days',
        'rating' => 4.7,
        'original_price' => 68000,
        'sale_price' => 45000,
        'is_flash_sale' => true,
      ],
    ];
}

// Standardize array keys for `renderDestinationCard`
$deals = array_map(function($deal) {
    $img = isset($deal['image_url']) ? $deal['image_url'] : (isset($deal['image']) ? $deal['image'] : '');
    
    // Auto-fix broken legacy links for Ladakh and India
    if (strpos($img, '581793796538-4f80e925b426') !== false || strpos($img, '1596422846543-75c6fc18a5cf') !== false) {
        $img = 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800';
    }
    if (strpos($img, '564507592208-0270b20c15eb') !== false || strpos($img, '1548013146-72479768bbaa') !== false) {
        $img = 'https://images.pexels.com/photos/1603650/pexels-photo-1603650.jpeg?auto=compress&cs=tinysrgb&w=800';
    }

    return [
        'id' => isset($deal['id']) ? (int)$deal['id'] : 1,
        'image' => $img,
        'country' => isset($deal['country']) ? $deal['country'] : '',
        'title' => isset($deal['title']) ? $deal['title'] : '',
        'duration' => isset($deal['duration']) ? $deal['duration'] : '',
        'rating' => isset($deal['rating']) ? $deal['rating'] : 0,
        'originalPrice' => isset($deal['original_price']) ? $deal['original_price'] : 0,
        'salePrice' => isset($deal['sale_price']) ? $deal['sale_price'] : 0,
        'isFlashSale' => isset($deal['is_flash_sale']) ? (bool)$deal['is_flash_sale'] : false,
    ];
}, $deals);
?>
<section id="deals" class="py-12 lg:py-16 bg-background">
  <div class="container mx-auto px-4">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
      <div>
        <h2 class="text-3xl lg:text-4xl font-bold text-foreground">
          Flash Sale. 
          <span class="text-muted-foreground font-normal">
            60% off cultural treasures.
          </span>
        </h2>
      </div>
      <div class="flex items-center gap-2 border border-border rounded-full px-4 py-2 text-sm font-body font-medium text-foreground shrink-0">
        <span class="w-2 h-2 rounded-full bg-sale animate-pulse"></span>
        4 days left
      </div>
    </div>

    <!-- Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($deals as $deal): ?>
        <?php renderDestinationCard($deal); ?>
      <?php endforeach; ?>
    </div>
  </div>
</section>
