
<style>
/* =========================================
   OWNER QUESTIONS — PREMIUM HEADER
========================================= */

.verification-faq-head {
    width: 100%;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 70px;
    padding: 10px 0 45px;
    border-bottom: 1px solid rgba(203, 162, 51, 0.22);
}


/* LEFT CONTENT */
.faq-heading-wrap {
    flex: 1;
    max-width: 650px;
}


/* SMALL GOLD LABEL */
.faq-tag {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 10px;

    margin-bottom: 18px;

    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2.8px;
    text-transform: uppercase;

    color: #CBA233;
}


/* GOLD LINE BEFORE LABEL */
.faq-tag::before {
    content: "";
    width: 30px;
    height: 1px;
    background: #CBA233;
    display: inline-block;
}


/* MAIN HEADING */
.verification-faq-head h2 {
    margin: 0;

    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(28px, 4vw, 32px);
    line-height: 1.08;
    font-weight: 500;
    letter-spacing: -1.5px;

    color: #001659;
}


/* GOLD HIGHLIGHT */
.verification-faq-head h2 span {
    display: block;
    color: #CBA233;
    font-style: italic;
}


/* DESCRIPTION */
.verification-faq-head p {
    flex: 0 0 390px;

    margin: 0;
    padding-bottom: 5px;

    font-family: "Inter", Arial, sans-serif;
    font-size: 15px;
    line-height: 1.85;
    font-weight: 400;

    color: #6d7b94;
}


/* =========================================
   TABLET
========================================= */

@media (max-width: 900px) {

    .verification-faq-head {
        flex-direction: column;
        align-items: flex-start;
        gap: 25px;
        padding-bottom: 35px;
    }

    .faq-heading-wrap {
        max-width: 100%;
    }

    .verification-faq-head p {
        flex: unset;
        max-width: 650px;
    }

}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 600px) {

    .verification-faq-head {
        gap: 22px;
        padding: 5px 0 30px;
    }

    .faq-tag {
        font-size: 9px;
        letter-spacing: 2px;
        margin-bottom: 14px;
    }

    .faq-tag::before {
        width: 22px;
    }

    .verification-faq-head h2 {
        font-size: 35px;
        line-height: 1.12;
        letter-spacing: -0.8px;
    }

    .verification-faq-head p {
        font-size: 14px;
        line-height: 1.7;
    }

}
</style>

<section class="verification-faq">

    <div class="verification-faq-head">

        <div>

            <span class="faq-tag">

                OWNER QUESTIONS

            </span>

            <h2>

                The seven questions every owner asks

            </h2>

        </div>

        <p>

            The Asset Exchange is designed to answer every important
            question before you enquire, inspect or purchase.

        </p>

    </div>

    <div class="verification-faq-grid">

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Can I buy it?',
            'desc'=>'Every listing clearly displays pricing, quantity, ownership status and availability.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Can I inspect it?',
            'desc'=>'Schedule an onsite or live video inspection before making your decision.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Can I transport it?',
            'desc'=>'Transport support and logistics assistance are available wherever required.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Is it worth the price?',
            'desc'=>'Condition grades and quality scores help compare value with confidence.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Who used it before?',
            'desc'=>'Property history, ownership and previous usage are shown whenever available.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'Can it fit my project?',
            'desc'=>'Project Matcher recommends only relevant assets based on your hospitality project.'
        ])

        @include('frontend.assets.partials.verification-inspection.question-card',[
            'title'=>'What risks exist?',
            'desc'=>'Inspection findings, documentation status and known issues are displayed transparently.'
        ])

    </div>

</section>