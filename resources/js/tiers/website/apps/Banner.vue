<script setup lang="ts">
import { defineProps } from "vue";

const props = defineProps({
   text1 : {type:String , required : true },
   text2 : {type:String , required : true },
   img : {type:String , required : true },
   lang:{type:String , required : true }
});

const isMobile = () => {
    if( screen.width <= 760 ) {
        return true;
    }
    else {
        return false;
    }
}
console.log(props)
const formatDescription = (description: string) => {
  return description.replace(/\/nextline\//g, '<br>');
};

</script>


<template>
<div class="aboutbanner-cont" id="section1" lang="{{ language() }}" >

   <div class="aboutbanner" :style="{ backgroundImage: 'url(' + props.img + ')' }">

       <h1 class="aboutbanner-h1">
           <span class="first-part" v-html="formatDescription(props.text1)"> 
           </span>
              <br>
           <span class="second-part" v-html="formatDescription(props.text2)"> 
           </span>
       </h1>

   </div>

<div class="custom-shape-divider-bottom-1722925591">
    <svg v-if="props.lang === 'en' "
        data-name="Layer 1" 
        xmlns="http://www.w3.org/2000/svg" 
        viewBox="0 0 1200 120" 
        preserveAspectRatio="none">
        <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z"
              class="shape-fill"
              fill="white">
        </path>
    </svg>
    <svg v-else 
        data-name="Layer 1" 
        xmlns="http://www.w3.org/2000/svg" 
        viewBox="0 0 1200 120" 
        preserveAspectRatio="none"
        class="ar-svg">
        <path d="M985.66,92.83C906.67,72,823.78,31,743.84,14.19c-82.26-17.34-168.06-16.33-250.45.39-57.84,11.73-114,31.07-172,41.86A600.21,600.21,0,0,1,0,27.35V120H1200V95.8C1132.19,118.92,1055.71,111.31,985.66,92.83Z" 
              class="shape-fill"
              fill="white">
        </path>
    </svg>
</div>

</div>
</template>
<style scoped lang="scss">
    .aboutbanner-cont{
    @media (max-width: 767px) {
        height: 195vw;
    }
    position: relative;
    height:59vw;
    width: 100%;
.aboutbanner{
    @media (max-width: 767px) {
        background-size: cover !important;
        padding-inline: 0px;
        padding-top: 81vw;
    }
    height: 100%;
    width: 100%;
    background-size: 100% 100% !important;
    background-position: center;
    background: linear-gradient(90deg, rgba(0,0,0,0.5242471988795518) 100%, rgba(0,212,255,1) 100%);
    padding-top: 18vw;
    padding-inline: 5vw;
    
    .aboutbanner-h1{
        margin-bottom: 3vw;
        width: fit-content;
        .first-part{
            @media (max-width: 767px) {
               display: block;
            //    text-align: center;
               font-size: 22px;
               width: 88%;
               margin: auto;
               margin-bottom: 28px;
            }
            color:  #FFD500;
            text-align: left;
            font-weight: bold;
            font-size: 2vw;
            font-family: 'Museo700normal';
        }
        .second-part{
            @media (max-width: 767px) {
                display: block;
                // text-align: center;
                font-size: 22px;
                width: 88%;
                margin: auto;
                margin-bottom: 28px;              
             }
            color: white;
            font-weight: lighter;
            font-size: 2vw;
        }

    }
}

.custom-shape-divider-bottom-1722925591 {
    position: absolute;
    bottom: -1px;
    left: -50vw;
    width: 151vw;
    overflow: hidden;
    line-height: 0;
    svg{
        transform:rotateY(180deg)  ;
    }
}

}
</style>