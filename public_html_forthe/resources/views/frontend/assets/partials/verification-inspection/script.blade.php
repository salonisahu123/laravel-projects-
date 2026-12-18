<script>
document.addEventListener("DOMContentLoaded",function(){

    /*==================================
      LEVEL CARD HOVER
    ==================================*/

    const levels=document.querySelectorAll(".verification-level");

    levels.forEach(function(card){

        card.addEventListener("mouseenter",function(){

            this.style.transform="translateY(-6px)";

        });

        card.addEventListener("mouseleave",function(){

            this.style.transform="translateY(0)";

        });

    });


    /*==================================
      FAQ CARD HOVER
    ==================================*/

    const faqCards=document.querySelectorAll(".faq-card");

    faqCards.forEach(function(card){

        card.addEventListener("mouseenter",function(){

            this.classList.add("active");

        });

        card.addEventListener("mouseleave",function(){

            this.classList.remove("active");

        });

    });


    /*==================================
      SCROLL ANIMATION
    ==================================*/

    const items=document.querySelectorAll(
        ".verification-level,.faq-card,.verification-hero"
    );

    const observer=new IntersectionObserver(function(entries){

        entries.forEach(function(entry){

            if(entry.isIntersecting){

                entry.target.style.opacity="1";

                entry.target.style.transform="translateY(0)";

            }

        });

    },{

        threshold:.15

    });


    items.forEach(function(item){

        item.style.opacity="0";

        item.style.transform="translateY(40px)";

        item.style.transition=".7s ease";

        observer.observe(item);

    });


    /*==================================
      ACTIVE FAQ CLICK
    ==================================*/

    faqCards.forEach(function(card){

        card.addEventListener("click",function(){

            faqCards.forEach(function(c){

                c.classList.remove("selected");

            });

            this.classList.add("selected");

        });

    });


    /*==================================
      ACTIVE LEVEL CLICK
    ==================================*/

    levels.forEach(function(level){

        level.addEventListener("click",function(){

            levels.forEach(function(item){

                item.classList.remove("active");

            });

            this.classList.add("active");

        });

    });

});
</script>