<?php
$features = [
  [
    'icon' => 'sparkles',
    'title' => 'Handcrafted Trips',
    'desc' => 'Every itinerary is designed by local experts for authentic, unforgettable experiences.',
  ],
  [
    'icon' => 'shield',
    'title' => 'Flexible Booking',
    'desc' => 'Free cancellation up to 30 days before departure. Add Flex for just ₹4,999/pp.',
  ],
  [
    'icon' => 'globe',
    'title' => 'All-Inclusive Packages',
    'desc' => 'Flights, hotels, tours & transfers included. No hidden costs, no surprises.',
  ],
  [
    'icon' => 'headphones',
    'title' => '24/7 Support',
    'desc' => 'Our travel experts are available around the clock, before, during, and after your trip.',
  ],
];
?>
<section class="py-12 lg:py-16 bg-gray-50/50">
  <div class="container mx-auto px-4">
    <h2 class="text-3xl lg:text-4xl font-bold text-foreground text-center mb-12">
      Why travel with <span class="text-accent">Wandera</span>
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
      <?php foreach ($features as $f): ?>
        <div class="text-center flex flex-col items-center gap-4">
          <div class="w-14 h-14 rounded-2xl bg-primary/15 flex items-center justify-center">
            <i data-lucide="<?php echo htmlspecialchars($f['icon']); ?>" class="w-7 h-7 text-primary"></i>
          </div>
          <h3 class="font-display font-semibold text-lg text-foreground">
            <?php echo htmlspecialchars($f['title']); ?>
          </h3>
          <p class="text-muted-foreground text-sm font-body leading-relaxed max-w-xs">
            <?php echo htmlspecialchars($f['desc']); ?>
          </p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
