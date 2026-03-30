<?php
function renderDestinationCard($deal) {
  $id = htmlspecialchars($deal['id']);
  $image = htmlspecialchars($deal['image']);
  $country = htmlspecialchars($deal['country']);
  $title = htmlspecialchars($deal['title']);
  $duration = htmlspecialchars($deal['duration']);
  $rating = number_format($deal['rating'], 1);
  $originalPrice = $deal['originalPrice'];
  $salePrice = $deal['salePrice'];
  $isFlashSale = isset($deal['isFlashSale']) ? $deal['isFlashSale'] : false;

  $discount = round((($originalPrice - $salePrice) / $originalPrice) * 100);
  $originalPriceFormatted = number_format($originalPrice);
  $salePriceFormatted = number_format($salePrice);

  $flashSaleHtml = '';
  if ($isFlashSale) {
      $flashSaleHtml = '
      <div class="inline-flex items-center rounded-md px-3 py-1 font-bold bg-[#f8d03f] text-black text-xs tracking-wide shadow-md gap-1">
        <i data-lucide="zap" class="w-3.5 h-3.5"></i>
        Flash Sale
      </div>';
  }

  echo <<<HTML
    <a href="trip.php?id=$id" class="group relative rounded-2xl overflow-hidden bg-white border border-border/30 hover:shadow-2xl transition-all duration-500 cursor-pointer flex flex-col h-full transform hover:-translate-y-1 block">
      <!-- Image -->
      <div class="relative h-64 overflow-hidden mask-image">
        <img
          src="$image"
          alt="$title"
          loading="lazy"
          width="768"
          height="512"
          class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-in-out"
          onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1596422846543-75c6fc18a5cf?auto=format&fit=crop&w=800';"
        />
        <div
          class="absolute inset-0"
          style="background: linear-gradient(to top, rgba(0,0,0,0.6) 0%, transparent 40%);"
        ></div>

        <!-- Badges -->
        <div class="absolute top-4 left-4 z-10">
          $flashSaleHtml
        </div>
        
        <div class="absolute bottom-4 right-4 z-10">
          <div class="inline-flex items-center rounded-full px-3 py-1 font-bold bg-white text-black text-sm tracking-wide shadow-md">
            -{$discount}%
          </div>
        </div>
        <div class="absolute bottom-4 left-4">
          <span class="text-white font-display text-2xl font-bold drop-shadow-md">
            $country
          </span>
        </div>
      </div>

      <!-- Content -->
      <div class="p-5 flex flex-col flex-grow bg-white">
        <h3 class="font-display font-bold text-foreground text-lg mb-3 line-clamp-2 leading-tight group-hover:text-primary transition-colors">
          $title
        </h3>

        <div class="flex items-center gap-4 text-muted-foreground text-sm font-body mb-auto pb-4">
          <span class="flex items-center gap-1.5 font-medium">
            <i data-lucide="calendar-days" class="w-4 h-4 opacity-70"></i>
            $duration
          </span>
          <span class="flex items-center gap-1 font-bold text-foreground">
            <i data-lucide="star" class="w-4 h-4 fill-[#F5A623] text-[#F5A623]"></i>
            $rating
          </span>
        </div>

        <div class="flex items-end justify-between mt-2 pt-4 border-t border-border/50">
          <div class="flex flex-col">
            <span class="text-sm text-muted-foreground line-through font-body mb-0.5">
              ₹$originalPriceFormatted
            </span>
            <div class="flex items-baseline gap-1">
              <span class="text-2xl font-extrabold text-[#1a1a1a] font-display">
                ₹$salePriceFormatted
              </span>
            </div>
          </div>
          <button class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center group-hover:bg-primary transition-colors">
            <i data-lucide="arrow-right" class="w-5 h-5"></i>
          </button>
        </div>
      </div>
    </a>
HTML;
}
?>
