<script setup lang="ts">
const scrollToTop = () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
};
</script>
<template>
<div class="top-button-cont">
    <button class="top-button btn" @click="scrollToTop">
        <svg xmlns="https://www.w3.org/2000/svg" 
             width="22" 
             height="22" 
             fill="white" 
             class="bi bi-caret-up-fill" 
             viewBox="0 0 16 16">
            <path d="m7.247 4.86-4.796 5.481c-.566.647-.106 1.659.753 1.659h9.592a1 1 0 0 0 .753-1.659l-4.796-5.48a1 1 0 0 0-1.506 0z">
            </path>
        </svg>
    </button>
</div>
</template>
<style scoped lang="scss">
    .top-button-cont{
        background: #086531;
        border-radius: 50%;
        width: 60px;
        height: 60px;
        position: fixed;
        bottom: 36px;
        right: 50px;
        z-index: 6;
        .top-button{
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0;
            cursor: pointer;
        }
    }
</style>