<section class="relative h-[80vh] min-h-[550px] flex items-center">
  <!-- Background (overflow-hidden scoped here so dropdowns aren't clipped) -->
  <div class="absolute inset-0 overflow-hidden">
    <img
      src="https://images.unsplash.com/photo-1499856871958-5b9627545d1a?q=80&w=1920&auto=format&fit=crop"
      alt="Beautiful landscape"
      class="absolute inset-0 w-full h-full object-cover"
      width="1920"
      height="1080"
    />
    <div
      class="absolute inset-0"
      style="background: var(--hero-overlay);"
    ></div>
  </div>

  <!-- Content -->
  <div class="relative z-10 container mx-auto px-4 flex flex-col gap-6">
    <div class="max-w-4xl text-center sm:text-left mx-auto sm:mx-0">
      <h1 class="text-4xl sm:text-6xl lg:text-7xl font-bold text-background leading-tight mb-6 font-display drop-shadow-md">
        Extraordinary vacation packages to
        <span class="text-primary italic">exotic destinations</span>
      </h1>
      <p class="text-background/90 text-lg sm:text-2xl font-body leading-relaxed max-w-2xl font-light drop-shadow-sm">
        Book the best value vacation packages with airfare, hotels, tours and transfers, all inclusive.
      </p>
    </div>

    <!-- Search bar -->
    <div class="max-w-4xl w-full mt-8 mx-auto sm:mx-0">
      <?php include 'search-bar.php'; ?>
    </div>
  </div>
</section>
