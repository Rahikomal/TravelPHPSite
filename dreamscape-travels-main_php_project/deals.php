<?php
$pageTitle = "Deals - Flash Sales on Trips";
include 'includes/header.php';
?>

<main class="pt-[72px]">
    <!-- Hero Header for Deals -->
    <div class="bg-[#1a1a1a] py-20 lg:py-28 text-center text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[#f8d03f] opacity-5 -top-[100px] rounded-full blur-[150px]"></div>
        <div class="relative z-10 container mx-auto px-4">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#f8d03f] mb-4 inline-block">Limited Offers</span>
            <h1 class="text-4xl lg:text-7xl font-display font-bold mb-6 drop-shadow-md tracking-tight">Exclusive <span class="text-[#f8d03f] italic underline underline-offset-8">Flash Sales</span></h1>
            <p class="text-white/60 text-lg sm:text-2xl font-body max-w-3xl mx-auto font-light leading-snug">
                Save up to 60% with our limited-time offers on handcrafted itineraries. Flights, hotels, and tours inclusive.
            </p>
        </div>
    </div>

    <?php include 'components/deals-section.php'; ?>
    <?php include 'components/why-choose-us.php'; ?>
    <?php include 'components/newsletter.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
