<div id="auth-modal" class="fixed inset-0 bg-black/60 z-[100] hidden flex-col items-center justify-center p-4 opacity-0 transition-opacity duration-300 backdrop-blur-sm">
  <div class="bg-white rounded-[32px] w-full max-w-[460px] overflow-hidden transform scale-95 transition-transform duration-300 shadow-[0_32px_64px_-12px_rgba(0,0,0,0.4)] relative">
    
    <!-- Top Bar / Header -->
    <div class="bg-[#f8d03f] px-8 py-6 relative">
      <button onclick="closeAuthModal()" class="absolute top-6 right-6 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center hover:bg-white transition-all shadow-sm hover:rotate-90">
        <i data-lucide="x" class="w-5 h-5 text-black"></i>
      </button>
      <h2 class="text-[22px] font-display font-bold text-black tracking-tight leading-tight">Expertly-planned trips</h2>
      <p class="text-[15px] font-body text-black/90 mt-0.5 font-medium">Up to 60% off</p>
    </div>

    <!-- Inner Scrollable Content -->
    <div class="max-h-[85vh] overflow-y-auto" style="scrollbar-width: none; -ms-overflow-style: none;">
      <style> .max-h-\[85vh\]::-webkit-scrollbar { display: none; } </style>

      <!-- Message Area -->
      <div id="auth-message" class="px-8 mt-4 hidden">
        <div class="p-3 rounded-xl text-sm font-medium text-center"></div>
      </div>

      <!-- Login View -->
      <div id="login-view" class="px-8 pt-6 pb-10">
        <h3 class="text-[26px] font-display font-medium text-center mb-8 text-[#1a1a1a]">Log in</h3>
        
        <div class="space-y-3.5 mb-8">
          <button class="w-full h-[52px] rounded-full border border-gray-200 flex items-center justify-center gap-3.5 hover:bg-gray-50 transition-all font-display text-[15px] font-bold text-[#1a1a1a]">
            <svg class="w-6 h-6" fill="#1877F2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Connect with Facebook
          </button>
          <button class="w-full h-[52px] rounded-full border border-gray-200 flex items-center justify-center gap-3.5 hover:bg-gray-50 transition-all font-display text-[15px] font-bold text-[#1a1a1a]">
            <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Connect with Google
          </button>
        </div>

        <div class="relative flex items-center justify-center mb-8">
          <hr class="w-full border-gray-100">
          <span class="absolute bg-white px-4 text-[13px] text-gray-400 font-body">or continue with your email</span>
        </div>

        <form id="login-form" class="space-y-4">
          <input type="hidden" name="action" value="login">
          <div class="relative">
            <input type="email" name="email" placeholder="Email" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
          </div>
          <div class="relative">
            <input type="password" name="password" placeholder="Password" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
            <button type="button" class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black transition-colors" onclick="togglePassword(this)">
              <i data-lucide="eye" class="w-5 h-5"></i>
            </button>
          </div>
          
          <div class="flex justify-center pt-2 pb-4">
            <a href="#" class="text-[14px] font-body text-gray-500 hover:text-black transition-all">Forgot your password?</a>
          </div>

          <button type="submit" class="w-full h-[56px] bg-black text-white rounded-full font-display font-bold text-[16px] hover:bg-gray-900 transition-all shadow-lg active:scale-[0.98]">
            Log in
          </button>
        </form>

        <p class="text-center font-body text-[15px] text-gray-500 mt-8">
          Don't have an account yet? <button onclick="toggleAuthView('signup')" class="text-black font-bold hover:underline underline-offset-4 decoration-2">Create an account</button>
        </p>
      </div>

      <!-- Signup View -->
      <div id="signup-view" class="px-8 pt-6 pb-10 hidden">
        <h3 class="text-[26px] font-display font-medium text-center mb-8 text-[#1a1a1a]">Create an account</h3>
        
        <div class="space-y-3.5 mb-8">
          <button class="w-full h-[52px] rounded-full border border-gray-200 flex items-center justify-center gap-3.5 hover:bg-gray-50 transition-all font-display text-[15px] font-bold text-[#1a1a1a]">
            <svg class="w-6 h-6" fill="#1877F2" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
            Connect with Facebook
          </button>
          <button class="w-full h-[52px] rounded-full border border-gray-200 flex items-center justify-center gap-3.5 hover:bg-gray-50 transition-all font-display text-[15px] font-bold text-[#1a1a1a]">
            <svg class="w-[22px] h-[22px]" viewBox="0 0 24 24"><path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
            Connect with Google
          </button>
        </div>

        <div class="relative flex items-center justify-center mb-8">
          <hr class="w-full border-gray-100">
          <span class="absolute bg-white px-4 text-[13px] text-gray-400 font-body">or continue with your email</span>
        </div>

        <form id="signup-form" class="space-y-4">
          <input type="hidden" name="action" value="signup">
          <div>
            <input type="text" name="name" placeholder="Name" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
          </div>
          <div>
            <input type="email" name="email" placeholder="Email" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
          </div>
          <div class="relative">
            <input type="password" name="password" placeholder="Password" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
            <button type="button" class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black transition-colors" onclick="togglePassword(this)">
              <i data-lucide="eye" class="w-5 h-5"></i>
            </button>
          </div>
          <div class="relative">
            <input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full h-[56px] px-5 rounded-2xl border border-gray-200 bg-gray-50/30 focus:bg-white focus:border-black outline-none font-body text-[15px] transition-all placeholder:text-gray-400" required />
            <button type="button" class="absolute right-5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-black transition-colors" onclick="togglePassword(this)">
              <i data-lucide="eye" class="w-5 h-5"></i>
            </button>
          </div>
          
          <div class="flex items-start gap-3.5 mt-6 pt-1">
            <div class="flex items-center h-6">
              <input type="checkbox" id="terms" class="w-5 h-5 rounded-md border-gray-300 text-black focus:ring-black accent-black cursor-pointer" required />
            </div>
            <label for="terms" class="text-[14px] font-body text-gray-500 leading-[1.5] cursor-pointer font-medium">
              I have read and accept the <a href="#" class="text-black font-bold underline underline-offset-4 decoration-2">Privacy policy</a>, and agree to join Dreamscape GO for free
            </label>
          </div>

          <button type="submit" class="w-full h-[56px] bg-black text-white rounded-full font-display font-bold text-[16px] hover:bg-gray-900 transition-all mt-8 shadow-lg active:scale-[0.98]">
            Create an account
          </button>
        </form>

        <p class="text-center font-body text-[15px] text-gray-500 mt-8">
          Already have an account? <button onclick="toggleAuthView('login')" class="text-black font-bold hover:underline underline-offset-4 decoration-2">Log in</button>
        </p>
      </div>
    </div>
  </div>
</div>

<script>
  function openAuthModal(view = 'login') {
    const modal = document.getElementById('auth-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    
    // reset message
    const msgArea = document.getElementById('auth-message');
    msgArea.classList.add('hidden');

    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        modal.classList.remove('opacity-0');
        modal.firstElementChild.classList.remove('scale-95');
        modal.firstElementChild.classList.add('scale-100');
      });
    });
    toggleAuthView(view);
    if (typeof lucide !== 'undefined') {
      lucide.createIcons();
    }
    document.body.style.overflow = 'hidden';
  }

  function closeAuthModal() {
    const modal = document.getElementById('auth-modal');
    modal.classList.add('opacity-0');
    modal.firstElementChild.classList.remove('scale-100');
    modal.firstElementChild.classList.add('scale-95');
    setTimeout(() => {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.body.style.overflow = '';
    }, 300);
  }

  function toggleAuthView(view) {
    const loginView = document.getElementById('login-view');
    const signupView = document.getElementById('signup-view');
    if (view === 'login') {
      loginView.classList.remove('hidden');
      signupView.classList.add('hidden');
    } else {
      loginView.classList.add('hidden');
      signupView.classList.remove('hidden');
    }
  }

  function togglePassword(btn) {
    const input = btn.previousElementSibling;
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
      input.type = 'text';
      icon.setAttribute('data-lucide', 'eye-off');
    } else {
      input.type = 'password';
      icon.setAttribute('data-lucide', 'eye');
    }
    lucide.createIcons();
  }

  function showAuthMessage(message, type = 'error') {
    const area = document.getElementById('auth-message');
    const div = area.querySelector('div');
    div.textContent = message;
    
    if (type === 'error') {
      div.className = 'p-3 rounded-xl text-sm font-medium text-center bg-red-50 text-red-600 border border-red-100';
    } else {
      div.className = 'p-3 rounded-xl text-sm font-medium text-center bg-green-50 text-green-600 border border-green-100';
    }
    
    area.classList.remove('hidden');
  }

  async function handleAuthSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    const originalText = submitBtn.textContent;
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Processing...';

    try {
      const response = await fetch('process-auth.php', {
        method: 'POST',
        body: formData
      });
      const result = await response.json();
      
      if (result.success) {
        showAuthMessage(result.message, 'success');
        setTimeout(() => {
          window.location.reload();
        }, 1500);
      } else {
        showAuthMessage(result.message, 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = originalText;
      }
    } catch (err) {
      showAuthMessage('An error occurred. Please try again.', 'error');
      submitBtn.disabled = false;
      submitBtn.textContent = originalText;
    }
  }

  document.getElementById('login-form').addEventListener('submit', handleAuthSubmit);
  document.getElementById('signup-form').addEventListener('submit', handleAuthSubmit);

  // Close when clicking outside
  document.getElementById('auth-modal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeAuthModal();
    }
  });
</script>
