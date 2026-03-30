<?php
require_once __DIR__ . '/../config/database.php';

$destinations = [];
$database = new Database();
$db = $database->getConnection();

if ($db) {
    try {
        $stmt = $db->query("SELECT * FROM popular_destinations ORDER BY trips_count DESC LIMIT 4");
        $destinations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Exception $e) {
        // Fallback below
    }
}

// Fallback to static data with high quality Unsplash images if DB fails or isn't setup
if (empty($destinations)) {
    $destinations = [
      ['id' => 1, 'name' => 'Goa', 'image_url' => 'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?q=80&w=800&auto=format&fit=crop', 'trips_count' => 24],
      ['id' => 2, 'name' => 'Kerala', 'image_url' => 'https://images.unsplash.com/photo-1602216056096-3b40cc0c9944?q=80&w=800&auto=format&fit=crop', 'trips_count' => 18],
      ['id' => 3, 'name' => 'Rajasthan', 'image_url' => 'https://images.unsplash.com/photo-1477587458883-47145ed94245?q=80&w=800&auto=format&fit=crop', 'trips_count' => 21],
      ['id' => 4, 'name' => 'Ladakh', 'image_url' => 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800', 'trips_count' => 15],
    ];
}

// Standardize array keys if fetched from DB
$destinations = array_map(function($d) {
    $img = isset($d['image_url']) ? $d['image_url'] : (isset($d['image']) ? $d['image'] : '');
    
    // Auto-fix broken legacy links from old DB seeds
    if (strpos($img, '581793796538-4f80e925b426') !== false || strpos($img, '1596422846543-75c6fc18a5cf') !== false) {
        $img = 'https://images.pexels.com/photos/15879225/pexels-photo-15879225.jpeg?auto=compress&cs=tinysrgb&w=800';
    }

    return [
        'id' => isset($d['id']) ? $d['id'] : 1,
        'name' => isset($d['name']) ? $d['name'] : '',
        'image' => $img,
        'trips' => isset($d['trips_count']) ? $d['trips_count'] : 0
    ];
}, $destinations);
?>
<section id="destinations" class="py-12 lg:py-16 bg-background">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl lg:text-4xl font-display font-bold text-foreground mb-12 text-center lg:text-left">
      Popular Destinations
    </h2>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
      <?php foreach ($destinations as $d): ?>
        <a
          href="trip.php?id=<?php echo $d['id']; ?>"
          class="group relative rounded-2xl overflow-hidden aspect-[3/4] cursor-pointer shadow-sm hover:shadow-lg transition-shadow duration-500"
        >
          <img
            src="<?php echo htmlspecialchars($d['image']); ?>"
            alt="<?php echo htmlspecialchars($d['name']); ?>"
            loading="lazy"
            width="768"
            height="512"
            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out"
            onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1596422846543-75c6fc18a5cf?auto=format&fit=crop&w=800';"
          />
          <div
            class="absolute inset-0"
            style="background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 50%);"
          ></div>
          <div class="absolute bottom-5 left-5">
            <h3 class="text-white font-display text-2xl lg:text-3xl font-bold drop-shadow-md">
              <?php echo htmlspecialchars($d['name']); ?>
            </h3>
            <p class="text-white/80 text-sm font-medium tracking-wide mt-1 drop-shadow-sm uppercase">
              <?php echo htmlspecialchars($d['trips']); ?> itineraries
            </p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
