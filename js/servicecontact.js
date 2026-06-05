
    const hamburgerWhite = document.getElementById('hamburgerWhite');
    const closeDarkBtn   = document.getElementById('closeDarkBtn');
    const navbarDark     = document.getElementById('navbarDark');
    const menuOverlay    = document.getElementById('menuOverlay');

    function openMenu() {
        navbarDark.classList.add('th-open');
    }

    function closeMenu() {
        navbarDark.classList.remove('th-open');
    }

    hamburgerWhite.addEventListener('click', openMenu);
    closeDarkBtn.addEventListener('click', closeMenu);
    menuOverlay.addEventListener('click', closeMenu);

    navbarDark.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });

    // ===== DROPDOWN =====
    const customSelect = document.getElementById('serviceSelect');
    const selectBtn    = customSelect.querySelector('.th-select-button');
    const selectedText = customSelect.querySelector('.th-selected-value');
    const options      = customSelect.querySelectorAll('.th-option');
    const popup        = document.getElementById('popupOverlay');

    selectBtn.addEventListener('click', () => customSelect.classList.toggle('th-active'));

    options.forEach(option => {
        option.addEventListener('click', () => {
            selectedText.innerText = option.innerText;
            selectedText.style.color = "#1e293b";
            customSelect.classList.remove('th-active');
        });
    });

    window.addEventListener('click', (e) => {
        if (!customSelect.contains(e.target)) customSelect.classList.remove('th-active');
    });

    // ===== FORM =====
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        popup.classList.add('th-show');
        this.reset();
        selectedText.innerText = "Select service";
        selectedText.style.color = "#94a3b8";
    });

    document.getElementById('closePopup').addEventListener('click', () => popup.classList.remove('th-show'));
