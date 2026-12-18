<script>

document.addEventListener("DOMContentLoaded",function(){

    const startBtn=document.querySelector(".matcher-primary-btn");

    if(startBtn){

        startBtn.addEventListener("click",function(e){

            const filter=document.getElementById("matcherFilter");

            if(filter){

                e.preventDefault();

                filter.scrollIntoView({

                    behavior:"smooth",

                    block:"start"

                });

            }

        });

    }

});

</script>