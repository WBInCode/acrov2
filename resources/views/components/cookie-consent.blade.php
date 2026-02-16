<div id="cookie-consent" class="msc-cookie-consent" style="display: none;">
    <div class="msc-cookie-container">
        <div class="msc-cookie-icon">
            <!-- Simple Cookie SVG Icon -->
            <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21.5 12C21.5 17.2467 17.2467 21.5 12 21.5C6.75329 21.5 2.5 17.2467 2.5 12C2.5 6.75329 6.75329 2.5 12 2.5C12.9816 2.5 13.9279 2.64883 14.8143 2.92484C14.3644 3.79158 14.1111 4.77383 14.1111 5.81481C14.1111 8.82864 16.5543 11.2718 19.5681 11.2718C20.6091 11.2718 21.5913 11.0185 22.4581 10.5686C22.7341 11.455 22.8829 12.4013 22.8829 13.3829" stroke="#D4AF37" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M8.5 9.5C8.5 10.0523 8.05228 10.5 7.5 10.5C6.94772 10.5 6.5 10.0523 6.5 9.5C6.5 8.94772 6.94772 8.5 7.5 8.5C8.05228 8.5 8.5 8.94772 8.5 9.5Z" fill="#D4AF37"/>
                <path d="M12.5 15.5C12.5 16.0523 12.0523 16.5 11.5 16.5C10.9477 16.5 10.5 16.0523 10.5 15.5C10.5 14.9477 10.9477 14.5 11.5 14.5C12.0523 14.5 12.5 14.9477 12.5 15.5Z" fill="#D4AF37"/>
                <path d="M16.5 17.5C16.5 18.0523 16.0523 18.5 15.5 18.5C14.9477 18.5 14.5 18.0523 14.5 17.5C14.5 16.9477 14.9477 16.5 15.5 16.5C16.0523 16.5 16.5 16.9477 16.5 17.5Z" fill="#D4AF37"/>
            </svg>
        </div>
        <div class="msc-cookie-content">
            <h4 class="msc-cookie-title">Dbamy o Twoją prywatność</h4>
            <p class="msc-cookie-text">
                Ta strona korzysta z plików cookies, aby zapewnić najlepszą jakość korzystania z naszej witryny. 
                Służą one do analizy ruchu i personalizacji treści.
            </p>
        </div>
        <div class="msc-cookie-actions">
            <button id="accept-cookies" class="msc-cookie-btn">Rozumiem</button>
        </div>
    </div>
</div>

<style>
    .msc-cookie-consent {
        position: fixed;
        bottom: 24px;
        right: 24px;
        max-width: 420px;
        width: calc(100% - 48px);
        background: rgba(8, 8, 8, 0.95);
        border: 1px solid rgba(212, 175, 55, 0.25);
        border-radius: 16px;
        z-index: 9999;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6), 0 0 20px rgba(212, 175, 55, 0.05);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        animation: slideInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        font-family: 'Roboto', -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
    }

    .msc-cookie-container {
        display: grid;
        grid-template-columns: auto 1fr;
        grid-template-areas: 
            "icon content"
            "actions actions";
        gap: 16px;
        padding: 24px;
    }

    .msc-cookie-icon {
        grid-area: icon;
        display: flex;
        align-items: flex-start;
        padding-top: 4px;
    }

    .msc-cookie-icon svg {
        width: 32px;
        height: 32px;
        filter: drop-shadow(0 0 8px rgba(212, 175, 55, 0.4));
    }

    .msc-cookie-content {
        grid-area: content;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .msc-cookie-title {
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .msc-cookie-text {
        color: #aaa;
        font-size: 0.85rem;
        line-height: 1.5;
        margin: 0;
    }

    .msc-cookie-actions {
        grid-area: actions;
        display: flex;
        justify-content: flex-end;
        margin-top: 8px;
    }

    .msc-cookie-btn {
        background: #D4AF37;
        color: #000;
        border: none;
        padding: 10px 24px;
        border-radius: 50px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.75rem;
        box-shadow: 0 4px 15px rgba(212, 175, 55, 0.2);
    }

    .msc-cookie-btn:hover {
        background: #E5C348;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(212, 175, 55, 0.3);
    }

    @keyframes slideInUp {
        from {
            transform: translateY(60px) scale(0.95);
            opacity: 0;
        }
        to {
            transform: translateY(0) scale(1);
            opacity: 1;
        }
    }

    @media (max-width: 500px) {
        .msc-cookie-consent {
            bottom: 0;
            right: 0;
            left: 0;
            width: 100%;
            max-width: none;
            border-radius: 20px 20px 0 0;
            border-bottom: none;
            border-left: none;
            border-right: none;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show always as requested
        setTimeout(function() {
            document.getElementById('cookie-consent').style.display = 'block';
        }, 1000);

        document.getElementById('accept-cookies').addEventListener('click', function() {
            localStorage.setItem('cookie_consent_accepted', 'true');
            const el = document.getElementById('cookie-consent');
            el.style.transition = 'all 0.5s ease';
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            setTimeout(function() {
                el.style.display = 'none';
            }, 500);
        });
    });
</script>
