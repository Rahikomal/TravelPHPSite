<?php
$pageTitle = "Contact Us - Wandera";
include 'includes/header.php';

$messageSent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Dummy mail sending simulation
    $messageSent = true;
}
?>

<main class="pt-[72px] bg-gray-50/20">
    <!-- Hero Header for Contact -->
    <div class="bg-[#1a1a1a] py-20 text-center text-white relative h-[350px] flex flex-col justify-center overflow-hidden">
        <div class="absolute inset-0 bg-[#f8d03f] opacity-5 -top-[150px] rounded-full blur-[200px]"></div>
        <div class="relative z-10 container mx-auto px-4">
            <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#f8d03f] mb-4 inline-block">Support 24/7</span>
            <h1 class="text-4xl lg:text-7xl font-display font-bold mb-4 drop-shadow-md">Get in touch</h1>
            <p class="text-white/60 text-lg sm:text-2xl font-body max-w-2xl mx-auto font-light leading-snug">
                Our travel experts are always ready to help you plan your next voyage. 
            </p>
        </div>
    </div>

    <section class="py-12 lg:py-20">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-12 lg:-mt-[150px] relative z-20">
                
                <!-- Contact Form Card -->
                <div class="lg:col-span-3 bg-white rounded-[3rem] shadow-2xl p-8 lg:p-12 border border-gray-100 text-left">
                    <h2 class="text-2xl lg:text-3xl font-bold font-display mb-8 text-black">Send us a message</h2>
                    
                    <?php if ($messageSent): ?>
                        <div class="bg-green-50 border border-green-100 text-green-700 px-6 py-4 rounded-2xl mb-8 flex items-center gap-3 font-medium animate-in slide-in-from-top duration-300">
                            <i data-lucide="check-circle" class="w-6 h-6"></i>
                            Your message has been sent successfully. We will get back to you shortly.
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="contact.php" class="grid grid-cols-1 md:grid-cols-2 gap-6 text-left">
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Name</label>
                            <input type="text" name="name" required placeholder="Arjun Kumar" class="px-6 h-14 border border-gray-100 bg-gray-50/50 rounded-2xl focus:ring-2 focus:ring-[#f8d03f] focus:bg-white focus:outline-none transition-all placeholder:text-gray-300 w-full font-medium" />
                        </div>
                        <div class="flex flex-col gap-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Email Address</label>
                            <input type="email" name="email" required placeholder="arjun@example.in" class="px-6 h-14 border border-gray-100 bg-gray-50/50 rounded-2xl focus:ring-2 focus:ring-[#f8d03f] focus:bg-white focus:outline-none transition-all placeholder:text-gray-300 w-full font-medium" />
                        </div>
                        <div class="flex flex-col gap-2 md:col-span-2">
                            <label class="text-xs font-bold text-gray-400 uppercase tracking-widest pl-1">Message</label>
                            <textarea name="message" required rows="5" placeholder="How can we help you plan your dream trip?" class="px-6 py-4 border border-gray-100 bg-gray-50/50 rounded-2xl focus:ring-2 focus:ring-[#f8d03f] focus:bg-white focus:outline-none transition-all placeholder:text-gray-300 w-full font-medium h-48"></textarea>
                        </div>
                        <button type="submit" class="md:col-span-2 bg-black hover:bg-black/90 text-white font-bold py-5 rounded-full shadow-xl mt-4 flex items-center justify-center gap-3 transition-transform active:scale-95 group">
                            <i data-lucide="send" class="w-5 h-5 text-[#f8d03f] group-hover:rotate-12 transition-transform"></i>
                            Send Message
                        </button>
                    </form>
                </div>

                <!-- Contact Sidebar Info -->
                <div class="lg:col-span-2 flex flex-col justify-center lg:pl-10">
                    <h2 class="text-3xl font-display font-bold mb-10 text-black leading-tight">Always here <br> when <span class="text-[#f8d03f] italic underline underline-offset-8">you need us.</span></h2>
                    
                    <div class="space-y-10">
                        <div class="flex items-start gap-6 group">
                            <div class="w-14 h-14 rounded-3xl bg-[#f8d03f]/10 text-black flex items-center justify-center shrink-0 shadow-sm border border-[#f8d03f]/20 group-hover:bg-[#f8d03f] transition-all duration-300">
                                <i data-lucide="phone" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Call Us</h4>
                                <p class="text-gray-400 font-body text-sm leading-relaxed mb-1">Available 24/7 for booking and support.</p>
                                <a href="tel:18001234567" class="text-black font-black text-xl hover:text-primary transition-colors">1800-123-4567</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-6 group">
                            <div class="w-14 h-14 rounded-3xl bg-[#f8d03f]/10 text-black flex items-center justify-center shrink-0 shadow-sm border border-[#f8d03f]/20 group-hover:bg-[#f8d03f] transition-all duration-300">
                                <i data-lucide="mail" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Email Us</h4>
                                <p class="text-gray-400 font-body text-sm leading-relaxed mb-1">For PR, partnerships and general queries.</p>
                                <a href="mailto:hello@wandera.in" class="text-black font-black text-xl hover:text-primary transition-colors">hello@wandera.in</a>
                            </div>
                        </div>

                        <div class="flex items-start gap-6 group">
                            <div class="w-14 h-14 rounded-3xl bg-[#f8d03f]/10 text-black flex items-center justify-center shrink-0 shadow-sm border border-[#f8d03f]/20 group-hover:bg-[#f8d03f] transition-all duration-300">
                                <i data-lucide="map-pin" class="w-6 h-6"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-lg mb-1">Headquarters</h4>
                                <p class="text-gray-500 font-body leading-relaxed text-sm">
                                    DLF Cyber City, Building 10, Tower B<br>
                                    14th Floor, Phase II, Gurugram<br>
                                    Haryana 122002, India
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>
