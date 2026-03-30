<form action="trip.php" method="GET" class="bg-white rounded-2xl sm:rounded-full shadow-search flex flex-col sm:flex-row items-center p-2 border border-border/30 mx-auto max-w-4xl relative w-full">
  <!-- From -->
  <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 py-2 w-full sm:w-auto relative group after:hidden sm:after:block after:absolute after:right-0 after:top-1/4 after:bottom-1/4 after:w-px after:bg-border">
    <div class="flex items-center gap-3">
      <i data-lucide="plane-takeoff" class="w-5 h-5 text-muted-foreground shrink-0"></i>
      <div class="flex flex-col flex-1">
        <label class="text-[11px] font-body text-gray-500 font-medium tracking-[0.02em]">Departure city</label>
        <div class="relative">
          <input
            type="text"
            id="from-input"
            name="from"
            placeholder="Where from?"
            class="bg-transparent outline-none text-foreground placeholder:text-gray-400 w-full font-body text-[15px] font-medium cursor-pointer truncate pr-4"
            onclick="toggleDropdown(event, 'from-dropdown')"
            readonly
          />
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
        </div>
      </div>
    </div>
    <!-- Dropdown (Anchored to Section) -->
    <div id="from-dropdown" class="absolute top-full left-0 mt-3 w-full sm:min-w-[320px] bg-white rounded-2xl shadow-[0_20px_60px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-3 hidden z-[100] max-h-[320px] overflow-y-auto animate-in fade-in zoom-in-95 duration-200">
      <div class="px-6 py-2 mb-2 font-body text-[11px] font-bold text-gray-400 uppercase tracking-[0.1em]">Recommended Cities</div>
      <div class="px-6 py-3 font-body text-[12px] font-bold text-[#f05a22]/80 uppercase tracking-widest hover:bg-gray-50 cursor-pointer transition-colors border-b border-gray-50 bg-[#f05a22]/5" onclick="selectItem('from-input', 'I\'M FLEXIBLE')">I'M FLEXIBLE</div>
      <div class="space-y-0.5 pt-2">
        <?php foreach (['Delhi (DEL)', 'Mumbai (BOM)', 'Bangalore (BLR)', 'Chennai (MAA)', 'Kochi (COK)', 'Hyderabad (HYD)', 'Kolkata (CCU)', 'Goa (GOI)', 'Ahmedabad (AMD)'] as $city): ?>
          <div class="px-6 py-3 font-body text-[14px] text-gray-700 hover:bg-gray-50 hover:text-[#f05a22] cursor-pointer transition-all flex items-center justify-between group/item" onclick="selectItem('from-input', '<?php echo trim($city); ?>')">
            <div class="flex items-center gap-3">
              <i data-lucide="plane" class="w-4 h-4 text-gray-400 group-hover/item:text-[#f05a22] transition-colors"></i>
              <span class="font-medium"><?php echo trim($city); ?></span>
            </div>
            <span class="text-[10px] text-gray-400 opacity-0 group-hover/item:opacity-100 transition-opacity">SELECT</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- To -->
  <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 py-2 w-full sm:w-auto relative group after:hidden sm:after:block after:absolute after:right-0 after:top-1/4 after:bottom-1/4 after:w-px after:bg-border">
    <div class="flex items-center gap-3">
      <i data-lucide="map-pin" class="w-5 h-5 text-muted-foreground shrink-0"></i>
      <div class="flex flex-col flex-1">
        <label class="text-[11px] font-body text-gray-500 font-medium tracking-[0.02em]">To</label>
        <div class="relative">
          <input
            type="text"
            id="to-input"
            name="destination"
            placeholder="Search destination"
            class="bg-transparent outline-none text-foreground placeholder:text-gray-400 w-full font-body text-[15px] font-medium cursor-pointer truncate pr-4"
            onclick="toggleDropdown(event, 'to-dropdown')"
            readonly
          />
          <i data-lucide="chevron-down" class="w-3.5 h-3.5 absolute right-0 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none"></i>
        </div>
      </div>
    </div>
    <!-- Dropdown (Anchored to Section) -->
    <div id="to-dropdown" class="absolute top-full left-0 mt-3 w-full sm:min-w-[320px] bg-white rounded-2xl shadow-[0_20px_60px_-10px_rgba(0,0,0,0.2)] border border-gray-100 py-3 hidden z-[100] max-h-[320px] overflow-y-auto animate-in fade-in zoom-in-95 duration-200">
      <div class="px-6 py-2 mb-2 font-body text-[11px] font-bold text-gray-400 uppercase tracking-[0.1em]">Popular Destinations</div>
      <div class="space-y-0.5 pt-2">
        <?php foreach (['Goa (Beaches)', 'Kerala (Backwaters)', 'Rajasthan (Heritage)', 'Ladakh (Leh)', 'Himachal (Manali)', 'Agra (Taj Mahal)', 'Sikkim (Hills)', 'Andaman Islands'] as $dest): ?>
          <div class="px-6 py-3 font-body text-[14px] text-gray-700 hover:bg-gray-50 hover:text-[#f05a22] cursor-pointer transition-all flex items-center justify-between group/item" onclick="selectItem('to-input', '<?php echo trim($dest); ?>')">
            <div class="flex items-center gap-3">
              <i data-lucide="map-pin" class="w-4 h-4 text-gray-400 group-hover/item:text-[#f05a22] transition-colors"></i>
              <span class="font-medium"><?php echo trim($dest); ?></span>
            </div>
            <span class="text-[10px] text-gray-400 opacity-0 group-hover/item:opacity-100 transition-opacity">CHOOSE</span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- Date -->
  <div class="flex-1 flex flex-col justify-center px-4 sm:px-6 py-2 w-full sm:w-auto relative group">
    <div class="flex items-center gap-3">
      <i data-lucide="calendar" class="w-5 h-5 text-muted-foreground shrink-0"></i>
      <div class="flex flex-col flex-1 relative">
        <label class="text-[11px] font-body text-gray-500 font-medium tracking-[0.02em]">Departure date</label>
        <input
          type="date"
          name="date"
          class="bg-transparent outline-none text-foreground placeholder:text-gray-400 w-full font-body text-[15px] font-medium cursor-pointer appearance-none"
          min="<?php echo date('Y-m-d'); ?>"
          onclick="this.showPicker()"
        />
      </div>
    </div>
  </div>

  <!-- Search button -->
  <button type="submit" class="bg-[#1a1a1a] hover:bg-black transition-all rounded-xl sm:rounded-full w-full sm:w-14 h-14 flex items-center justify-center text-white font-semibold font-body text-base mt-2 sm:mt-0 flex-shrink-0">
    <i data-lucide="search" class="w-5 h-5"></i>
  </button>
</form>

<script>
  function toggleDropdown(event, dropdownId) {
    event.stopPropagation();
    const dropdown = document.getElementById(dropdownId);
    if (dropdown.classList.contains('hidden')) {
      // Close any other dropdowns first if multiple exist
      document.querySelectorAll('[id$="-dropdown"]').forEach(el => el.classList.add('hidden'));
      dropdown.classList.remove('hidden');
    } else {
      dropdown.classList.add('hidden');
    }
  }

  function selectItem(inputId, value) {
    const input = document.getElementById(inputId);
    input.value = value;
    input.classList.add('text-black');
    // Hide all dropdowns
    document.querySelectorAll('[id$="-dropdown"]').forEach(el => el.classList.add('hidden'));
  }

  // Close dropdowns when clicking/touching outside any dropdown
  function closeAllDropdowns() {
    document.querySelectorAll('[id$="-dropdown"]').forEach(el => el.classList.add('hidden'));
  }

  document.addEventListener('click', function(e) {
    if (!e.target.closest('[id$="-dropdown"]')) {
      closeAllDropdowns();
    }
  });

  // Mobile: close on touchstart outside dropdown/input
  document.addEventListener('touchstart', function(e) {
    if (!e.target.closest('[id$="-dropdown"]') &&
        e.target.id !== 'from-input' &&
        e.target.id !== 'to-input') {
      closeAllDropdowns();
    }
  }, { passive: true });
</script>
