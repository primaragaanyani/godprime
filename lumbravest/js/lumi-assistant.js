/**
 * ===================================
 * LUMI - FLOATING ASSISTANT
 * ===================================
 */

let lumiVisible = true;
let currentStep = 0;

const lumiMessages = {
    initial: [
        "Halo! 👋",
        "Saya Lumi, asisten virtual Anda.",
        "Apa yang Anda miliki?"
    ],
    farmer: [
        "Petani/Produsen! 🌾",
        "Kami dapat membantu Anda:",
        "• Akses pasar lebih luas",
        "• Harga lebih adil",
        "• Kurangi food loss"
    ],
    warehouse: [
        "Pemilik Gudang! 🏭",
        "Optimalkan gudang Anda:",
        "• Isi kapasitas kosong",
        "• Revenue tambahan",
        "• Smart matching"
    ],
    logistics: [
        "Armada Logistik! 🚛",
        "Efisiensi armada Anda:",
        "• Kurangi trip kosong",
        "• Route optimal",
        "• Utilisasi maksimal"
    ],
    coldStorage: [
        "Cold Storage! ❄",
        "Maksimalkan cold storage:",
        "• Capacity planning",
        "• Dynamic pricing",
        "• Energy efficiency"
    ],
    distributor: [
        "Distributor! 📦",
        "Optimasi distribusi:",
        "• Supply visibility",
        "• Reduced waste",
        "• Better margins"
    ],
    retail: [
        "Retail! 🏪",
        "Keuntungan untuk Anda:",
        "• Fresh produce",
        "• Less waste",
        "• Better pricing"
    ],
    investor: [
        "Investor! 💰",
        "Investasi berbasis data:",
        "• Data-driven decisions",
        "• Portfolio optimization",
        "• National impact"
    ],
    cooperative: [
        "Koperasi/BUMN! 🤝",
        "Kolaborasi kolektif:",
        "• Scale efficiency",
        "• Member benefits",
        "• Community impact"
    ],
    other: [
        "Baik! 😊",
        "Lumbravest terbuka untuk semua pemain ekosistem pangan.",
        "Mari diskusikan bagaimana kami dapat membantu Anda."
    ]
};

const nextSteps = {
    farmer: "Hitung potensi lahan Anda",
    warehouse: "Analisis kapasitas gudang",
    logistics: "Optimasi rute armada",
    coldStorage: "Valuasi cold storage",
    distributor: "Expand jaringan distribusi",
    retail: "Improve supply chain",
    investor: "Lihat opportunity",
    cooperative: "Join ecosystem",
    other: "Konsultasi gratis"
};

function initLumiAssistant() {
    const orb = document.querySelector('.lumi-orb');
    const chat = document.querySelector('.lumi-chat');
    const toggle = document.querySelector('.lumi-toggle');
    const options = document.querySelectorAll('.chat-option');
    
    if (!orb) return;
    
    console.log('✅ LUMI Assistant Initialized');
    
    // Show initial message after delay
    setTimeout(() => {
        showInitialMessage();
    }, 2000);
    
    // Toggle chat on orb click
    orb.addEventListener('click', () => {
        toggleChat();
    });
    
    // Handle option clicks
    options.forEach(option => {
        option.addEventListener('click', (e) => {
            const response = e.target.dataset.response;
            handleUserResponse(response);
        });
    });
    
    // Toggle button for mobile
    if (toggle) {
        toggle.addEventListener('click', () => {
            toggleChat();
        });
    }
}

function showInitialMessage() {
    const chat = document.querySelector('.lumi-chat');
    const messageEl = document.getElementById('lumi-message');
    const optionsEl = document.getElementById('lumi-options');
    
    if (!chat || !messageEl) return;
    
    let step = 0;
    
    const interval = setInterval(() => {
        if (step < lumiMessages.initial.length) {
            messageEl.textContent = lumiMessages.initial[step];
            step++;
            
            if (step === lumiMessages.initial.length) {
                clearInterval(interval);
                chat.classList.add('visible');
                
                // Show options after last message
                setTimeout(() => {
                    optionsEl.style.opacity = '1';
                    optionsEl.style.pointerEvents = 'auto';
                }, 500);
            }
        }
    }, 1500);
}

function toggleChat() {
    const chat = document.querySelector('.lumi-chat');
    if (chat) {
        chat.classList.toggle('visible');
        lumiVisible = chat.classList.contains('visible');
    }
}

function handleUserResponse(response) {
    const messageEl = document.getElementById('lumi-message');
    const optionsEl = document.getElementById('lumi-options');
    
    if (!messageEl) return;
    
    // Hide options temporarily
    optionsEl.style.opacity = '0';
    optionsEl.style.pointerEvents = 'none';
    
    // Show appropriate message
    const messages = lumiMessages[response] || lumiMessages.other;
    let step = 0;
    
    const interval = setInterval(() => {
        if (step < messages.length) {
            messageEl.textContent = messages[step];
            step++;
            
            if (step === messages.length) {
                clearInterval(interval);
                
                // Show CTA after message
                setTimeout(() => {
                    showCTAForResponse(response);
                }, 1000);
            }
        }
    }, 1200);
    
    // Store selection
    currentStep = response;
}

function showCTAForResponse(response) {
    const messageEl = document.getElementById('lumi-message');
    const optionsEl = document.getElementById('lumi-options');
    
    if (!messageEl || !optionsEl) return;
    
    const ctaText = nextSteps[response] || nextSteps.other;
    messageEl.textContent = `Siap untuk ${ctaText.toLowerCase()}?`;
    
    // Update options to show CTA
    optionsEl.innerHTML = `
        <button class="chat-option cta-primary" onclick="startOnboarding('${response}')">
            ${ctaText}
        </button>
        <button class="chat-option" onclick="resetLumi()">
            Kembali
        </button>
    `;
    
    optionsEl.style.opacity = '1';
    optionsEl.style.pointerEvents = 'auto';
}

function startOnboarding(type) {
    console.log('Starting onboarding for:', type);
    
    // Scroll to join section
    const joinSection = document.getElementById('join');
    if (joinSection) {
        joinSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    
    // Highlight appropriate asset card
    const assetCard = document.querySelector(`.asset-card[data-asset="${type}"]`);
    if (assetCard) {
        assetCard.click();
    }
    
    // Hide chat
    toggleChat();
}

function resetLumi() {
    const optionsEl = document.getElementById('lumi-options');
    
    if (!optionsEl) return;
    
    // Restore original options
    optionsEl.innerHTML = `
        <button class="chat-option" data-response="farmer">Saya Petani</button>
        <button class="chat-option" data-response="warehouse">Saya Punya Gudang</button>
        <button class="chat-option" data-response="logistics">Saya Punya Armada</button>
        <button class="chat-option" data-response="other">Lainnya</button>
    `;
    
    // Re-attach event listeners
    document.querySelectorAll('.chat-option').forEach(option => {
        option.addEventListener('click', (e) => {
            const response = e.target.dataset.response;
            handleUserResponse(response);
        });
    });
    
    // Show initial message again
    showInitialMessage();
}

// Update LUMI from asset selection
function updateLumiFromSelection(assetType) {
    const chat = document.querySelector('.lumi-chat');
    const messageEl = document.getElementById('lumi-message');
    
    if (chat && messageEl) {
        chat.classList.add('visible');
        
        const messages = lumiMessages[assetType] || lumiMessages.other;
        messageEl.textContent = messages[messages.length - 1];
    }
}

// Make functions globally available
window.startOnboarding = startOnboarding;
window.resetLumi = resetLumi;
window.updateLumiFromSelection = updateLumiFromSelection;
