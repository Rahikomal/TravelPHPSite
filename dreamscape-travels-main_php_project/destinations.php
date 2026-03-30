<?php
$pageTitle = "Destinations - Wandera";
include 'includes/header.php';
?>

<main class="pt-[72px]">
    <!-- Hero Header for Destinations -->
    <div class="bg-[#1a1a1a] py-20 lg:py-28 text-center text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-[#f8d03f] opacity-5 -top-[100px] rounded-full blur-[150px]"></div>
        <div class="relative z-10 container mx-auto px-4">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#f8d03f] mb-4 inline-block">Explore the World</span>
            <h1 class="text-4xl lg:text-7xl font-display font-bold mb-6 drop-shadow-md tracking-tight">Our <span class="text-[#f8d03f] italic underline underline-offset-8">Destinations</span></h1>
            <p class="text-white/60 text-lg sm:text-2xl font-body max-w-2xl mx-auto font-light leading-snug">Find your next extraordinary adventure across the globe with our handcrafted itineraries.</p>
        </div>
    </div>

    <?php include 'components/popular-destinations.php'; ?>
    <?php include 'components/why-choose-us.php'; ?>
    <?php include 'components/newsletter.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
