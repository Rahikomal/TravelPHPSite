<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle : 'Wandera - Travel Booking'; ?></title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSS Variables and Base styles -->
    <link rel="stylesheet" href="assets/css/styles.css">

    <!-- Tailwind CSS (CDN for standalone usage) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: ["class"],
        theme: {
          container: {
            center: true,
            padding: "2rem",
            screens: {
              "2xl": "1400px",
            },
          },
          extend: {
            fontFamily: {
              display: ['var(--font-display)'],
              body: ['var(--font-body)'],
            },
            colors: {
              border: "hsl(var(--border))",
              input: "hsl(var(--input))",
              ring: "hsl(var(--ring))",
              background: "hsl(var(--background))",
              foreground: "hsl(var(--foreground))",
              primary: {
                DEFAULT: "hsl(var(--primary))",
                foreground: "hsl(var(--primary-foreground))",
              },
              secondary: {
                DEFAULT: "hsl(var(--secondary))",
                foreground: "hsl(var(--secondary-foreground))",
              },
              destructive: {
                DEFAULT: "hsl(var(--destructive))",
                foreground: "hsl(var(--destructive-foreground))",
              },
              muted: {
                DEFAULT: "hsl(var(--muted))",
                foreground: "hsl(var(--muted-foreground))",
              },
              accent: {
                DEFAULT: "hsl(var(--accent))",
                foreground: "hsl(var(--accent-foreground))",
              },
              popover: {
                DEFAULT: "hsl(var(--popover))",
                foreground: "hsl(var(--popover-foreground))",
              },
              card: {
                DEFAULT: "hsl(var(--card))",
                foreground: "hsl(var(--card-foreground))",
              },
              sale: {
                DEFAULT: "hsl(var(--sale))",
                foreground: "hsl(var(--sale-foreground))",
              },
            },
            boxShadow: {
              card: "var(--shadow-card)",
              "card-hover": "var(--shadow-card-hover)",
              search: "var(--shadow-search)",
            },
            borderRadius: {
              lg: "var(--radius)",
              md: "calc(var(--radius) - 2px)",
              sm: "calc(var(--radius) - 4px)",
            }
          }
        }
      }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-background text-foreground min-h-screen">
    <header class="fixed top-0 left-0 right-0 z-50">
      <!-- Top banner -->
      <div class="bg-[#f8d03f] text-black text-center py-2.5 text-sm font-medium font-body transition-transform">
        <span class="hidden sm:inline">Add Flex for just ₹4,999 /pp. Cancel for any reason.</span>
        <span class="sm:hidden">Add Flex for just ₹4,999 /pp</span>
      </div>

      <!-- Main nav -->
      <nav class="bg-[#1a1a1a] text-white">
        <div class="container mx-auto flex items-center justify-between h-[72px] px-4">
          <!-- Left links -->
          <div class="hidden md:flex items-center gap-6 flex-1">
            <?php
            $navLinks = [
              ['label' => 'Destinations', 'href' => 'destinations.php'],
              ['label' => 'Trip Style', 'href' => 'destinations.php'],
              ['label' => 'Deals', 'href' => 'deals.php'],
            ];
            foreach ($navLinks as $link): ?>
              <a
                href="<?php echo htmlspecialchars($link['href']); ?>"
                class="text-white/90 hover:text-white transition-colors text-[15px] font-medium tracking-wide"
              >
                <?php echo htmlspecialchars($link['label']); ?>
              </a>
            <?php endforeach; ?>
          </div>

          <!-- Center Logo -->
          <div class="flex-shrink-0 flex justify-center flex-1 md:flex-none">
            <a href="index.php" class="flex items-center gap-2 text-white font-display text-3xl font-bold tracking-tight">
              <i data-lucide="plane" class="w-7 h-7"></i>
              Wandera
            </a>
          </div>

          <!-- Right side -->
          <div class="hidden md:flex items-center justify-end gap-6 flex-1">
            <a href="tel:+9118001234567" class="text-white/90 hover:text-white text-[15px] flex items-center gap-1.5 font-medium tracking-wide">
              Book now: 1800-123-4567
            </a>
            <a href="contact.php" class="text-white/90 hover:text-white text-[15px] font-medium tracking-wide border-r border-white/20 pr-6">
              Help
            </a>
            <div class="flex items-center gap-4 pl-2">
              <span class="text-xl">🇮🇳</span>
              <div class="relative group">
                <button class="flex items-center justify-center w-10 h-10 rounded border border-white/30 hover:border-white transition-colors">
                  <i data-lucide="user" class="w-5 h-5"></i>
                </button>
                <!-- Auth Dropdown simulation -->
                <div class="absolute right-0 top-full mt-2 w-72 bg-white rounded-xl shadow-xl border border-border opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 origin-top-right">
                  <div class="p-5">
                    <?php if (isset($_SESSION['user_id'])): ?>
                      <h3 class="text-foreground text-xl font-display font-bold mb-2">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
                      <p class="text-gray-500 text-sm mb-6"><?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
                      <ul class="space-y-3 mb-6">
                        <li><a href="my-bookings.php" class="text-gray-700 hover:text-black font-medium flex items-center gap-2"><i data-lucide="briefcase" class="w-4 h-4 text-gray-400"></i> My Bookings</a></li>
                        <li><a href="#" class="text-gray-700 hover:text-black font-medium flex items-center gap-2"><i data-lucide="heart" class="w-4 h-4 text-gray-400"></i> Wishlist</a></li>
                      </ul>
                      <form action="process-auth.php" method="POST">
                        <input type="hidden" name="action" value="logout">
                        <button type="submit" class="w-full bg-red-50 text-red-600 rounded-full py-3 font-semibold hover:bg-red-100 transition-colors">Log out</button>
                      </form>
                    <?php else: ?>
                      <h3 class="text-foreground text-xl font-display font-bold mb-6">My Account</h3>
                      <button onclick="openAuthModal('login')" class="w-full bg-[#1a1a1a] text-white rounded-full py-3 font-semibold mb-4 hover:bg-black transition-colors">Log in</button>
                      <div class="text-center">
                        <button onclick="openAuthModal('signup')" class="text-sm font-medium text-foreground underline hover:text-primary">Create an account</button>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <!-- Mobile toggle -->
          <div class="md:hidden flex items-center justify-end flex-1">
            <button
              class="text-white"
              onclick="document.getElementById('mobile-menu').classList.toggle('hidden')"
              aria-label="Toggle menu"
            >
              <i data-lucide="menu" class="w-7 h-7"></i>
            </button>
          </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-foreground border-t border-background/10 pb-4">
          <ul class="flex flex-col px-4 pt-2 gap-1">
            <?php foreach ($navLinks as $link): ?>
              <li>
                <a
                  href="<?php echo htmlspecialchars($link['href']); ?>"
                  class="block py-3 text-background/80 hover:text-primary transition-colors font-medium"
                  onclick="document.getElementById('mobile-menu').classList.add('hidden')"
                >
                  <?php echo htmlspecialchars($link['label']); ?>
                </a>
              </li>
            <?php endforeach; ?>
            <li class="pt-2 border-t border-background/10 mt-2">
              <a href="tel:+9118001234567" class="block py-3 text-background/70 text-sm flex items-center gap-2">
                <i data-lucide="phone" class="w-4 h-4"></i> 1800-123-4567
              </a>
            </li>
          </ul>
        </div>
      </nav>
    </header>
