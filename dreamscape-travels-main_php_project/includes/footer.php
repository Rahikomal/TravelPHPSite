    <footer class="bg-foreground pt-16 pb-8">
      <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-12">
          <!-- Brand -->
          <div class="col-span-2 md:col-span-1">
            <a href="/" class="flex items-center gap-2 text-background font-display text-xl font-bold mb-4">
              <i data-lucide="plane" class="w-5 h-5 text-primary"></i>
              Wandera
            </a>
            <p class="text-background/50 text-sm font-body leading-relaxed">
              Handcrafted travel experiences to the world's most extraordinary destinations.
            </p>
          </div>

          <!-- Link columns -->
          <?php
          $footerLinks = [
            'Destinations' => ["North India", "South India", "Coastal India", "Himalayas", "North East", "Desert & Forts"],
            'Trip Styles' => ["Adventure", "Cultural & Heritage", "Beach & Ayurveda", "Honeymoon", "Family Tours", "Luxury Palace"],
            'Company' => ["About Us", "Careers", "Press", "Blog", "Partners", "Contact"],
            'Support' => ["Help Center", "Travel Insurance", "Cancellation Policy", "Privacy Policy", "Terms of Service"],
          ];
          
          foreach ($footerLinks as $category => $links): ?>
            <div>
              <h4 class="text-background font-body font-semibold text-sm mb-4">
                <?php echo htmlspecialchars($category); ?>
              </h4>
              <ul class="space-y-2">
                <?php foreach ($links as $link): ?>
                  <li>
                    <a
                      href="#"
                      class="text-background/50 hover:text-primary transition-colors text-sm font-body"
                    >
                      <?php echo htmlspecialchars($link); ?>
                    </a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>

        <!-- Bottom -->
        <div class="border-t border-background/10 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4">
          <p class="text-background/40 text-xs font-body">
            &copy; 2026 Wandera. All rights reserved.
          </p>
          <div class="flex items-center gap-6">
            <?php foreach (["Facebook", "Instagram", "Twitter", "YouTube"] as $s): ?>
              <a href="#" class="text-background/40 hover:text-primary transition-colors text-xs font-body">
                <?php echo htmlspecialchars($s); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </footer>
    
    <script>
      // Initialize Lucide icons
      lucide.createIcons();
    </script>
    <?php include __DIR__ . '/../components/auth-modals.php'; ?>
</body>
</html>
