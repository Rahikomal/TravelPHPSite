<?php
$pageTitle = "About Us - Wandera";
include 'includes/header.php';
?>

<main class="pt-[72px]">
    <!-- Hero Header for About -->
    <div class="relative py-20 lg:py-32 bg-[#1a1a1a] text-center overflow-hidden">
        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470?q=80&w=1920&auto=format&fit=crop" class="absolute inset-0 w-full h-full object-cover opacity-20" alt="About Us Background">
        <div class="relative z-10 container mx-auto px-4">
            <h1 class="text-4xl lg:text-7xl font-display font-bold text-white mb-6 drop-shadow-md">Crafting extraordinary <br class="hidden md:block"> <span class="text-[#f8d03f] italic">travel stories</span></h1>
            <p class="text-white/80 text-lg sm:text-2xl font-body max-w-3xl mx-auto font-light leading-relaxed">
                We believe travel should be immersive, seamless, and deeply personal. Our mission is to handcraft experiences that stay with you forever.
            </p>
        </div>
    </div>

    <!-- Vision Section -->
    <section class="py-12 lg:py-20 bg-white">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-24 items-center">
                <div class="relative order-2 lg:order-1">
                    <div class="grid grid-cols-2 gap-4">
                        <img src="https://images.unsplash.com/photo-1542314831-c6a4d14eff50?q=80&w=800&auto=format&fit=crop" class="rounded-[2rem] shadow-xl w-full h-72 object-cover" alt="Traveler 1">
                        <img src="https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?q=80&w=800&auto=format&fit=crop" class="rounded-[2rem] shadow-xl w-full h-72 object-cover mt-12" alt="Traveler 2">
                    </div>
                    <div class="absolute -bottom-6 -left-6 bg-[#f8d03f] text-black p-8 rounded-3xl shadow-2xl hidden md:block">
                        <p class="text-4xl font-display font-black">10+</p>
                        <p class="text-xs font-bold uppercase tracking-widest">Years of Expertise</p>
                    </div>
                </div>
                <div class="order-1 lg:order-2">
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#f8d03f] mb-4 inline-block">The Wandera Way</span>
                    <h2 class="text-3xl lg:text-5xl font-bold font-display mb-8 text-black leading-tight">Authenticity in <br> every itinerary</h2>
                    <div class="space-y-6">
                        <p class="text-gray-500 font-body leading-relaxed text-lg">
                            Wandera was born from a passion for discovering hidden gems. We curate every detail of your trip—from boutique stays to local guides—to ensure you experience the heart of each destination.
                        </p>
                        <p class="text-gray-500 font-body leading-relaxed text-lg pb-4 border-b border-gray-100">
                            Our team of travel crafters works tirelessly to bring you exclusive access and the best value, all while ensuring your journey is completely stress-free.
                        </p>
                        <a href="destinations.php" class="inline-flex bg-black text-white font-bold px-10 py-5 rounded-full shadow-2xl hover:scale-105 transition-transform items-center gap-3">
                            Discover Our Trips <i data-lucide="arrow-right" class="w-5 h-5 text-[#f8d03f]"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-12 bg-gray-50/50">
        <div class="container mx-auto px-4 flex flex-wrap justify-around gap-12 text-center">
            <div>
                <p class="text-4xl font-display font-black text-black">8,000+</p>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mt-1">Happy Travelers</p>
            </div>
            <div>
                <p class="text-4xl font-display font-black text-black">4.9/5</p>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mt-1">Average Rating</p>
            </div>
            <div>
                <p class="text-4xl font-display font-black text-black">200+</p>
                <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mt-1">Hidden Gems</p>
            </div>
        </div>
    </section>

    <?php include 'components/why-choose-us.php'; ?>
    <?php include 'components/newsletter.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
