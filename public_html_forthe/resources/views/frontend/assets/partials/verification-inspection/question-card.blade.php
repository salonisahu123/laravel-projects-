<!-- =========================================================
     VERIFICATION INSPECTION - LUXURY FAQ QUESTION CARD
     Path: resources/views/frontend/assets/partials/verification-inspection/question-card.blade.php
     (Self-Contained Luxury CSS + Semantic Blade Markup)
========================================================= -->

<style>
/* =========================================================
   LUXURY QUESTION CARD (.faq-card)
========================================================= */
.faq-card {
    position: relative;
    background: #ffffff;
    border: 1.5px solid #ded6c5;
    border-radius: 12px;
    padding: 16px 18px;
    box-shadow: 0 4px 14px rgba(8, 38, 27, 0.04);
    display: flex;
    align-items: flex-start;
    gap: 14px;
    transition: all 0.25s cubic-bezier(0.2, 0.8, 0.2, 1);
    cursor: default;
    overflow: hidden;
    font-family: 'Plus Jakarta Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
}

/* Card Top Gold Accent Bar */
.faq-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: #ded6c5;
    transition: all 0.25s ease;
}

.faq-card:hover {
    transform: translateY(-3px);
    border-color: #08261b;
    box-shadow: 0 10px 24px rgba(8, 38, 27, 0.10);
}

.faq-card:hover::before {
    background: linear-gradient(90deg, #c58a2b 0%, #dfb76c 100%);
}

/* 1. FAQ Icon */
.faq-icon {
    width: 38px;
    height: 38px;
    min-width: 38px;
    border-radius: 10px;
    background: #f5f0e4;
    color: #08261b;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    border: 1.2px solid #e2d7c5;
    transition: all 0.25s ease;
    margin-top: 1px;
}

.faq-card:hover .faq-icon {
    background: #08261b;
    color: #dfb76c;
    border-color: #08261b;
    transform: scale(1.05);
}

/* 2. FAQ Content */
.faq-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.faq-content h4 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 16.5px;
    font-weight: 800;
    color: #08261b;
    margin: 0 0 5px;
    letter-spacing: -0.2px;
    line-height: 1.25;
    transition: color 0.2s ease;
}

.faq-card:hover .faq-content h4 {
    color: #051911;
}

.faq-content p {
    margin: 0;
    color: #2c3e35;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 500;
}

/* 3. FAQ Arrow */
.faq-arrow {
    width: 28px;
    height: 28px;
    min-width: 28px;
    border-radius: 50%;
    background: #faf8f5;
    color: #8f7d66;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    border: 1px solid #e5dcce;
    transition: all 0.25s ease;
    margin-top: 2px;
}

.faq-card:hover .faq-arrow {
    background: #08261b;
    color: #dfb76c;
    border-color: #08261b;
    transform: translateX(3px);
}

@media (max-width: 768px) {
    .faq-card {
        padding: 14px 14px;
        gap: 10px;
    }
    .faq-content h4 {
        font-size: 15px;
    }
    .faq-content p {
        font-size: 11.5px;
    }
}
</style>

<div class="faq-card">

    {{-- Question Icon Box --}}
    <div class="faq-icon">
        <i class="fa-solid fa-circle-question"></i>
    </div>

    {{-- Question Title & Description --}}
    <div class="faq-content">
        <h4>{{ $title ?? 'Frequently Asked Question' }}</h4>
        <p>{{ $desc ?? '' }}</p>
    </div>

    {{-- Interactive Right Arrow --}}
    <div class="faq-arrow">
        <i class="fa-solid fa-arrow-right"></i>
    </div>

</div>
