<script setup lang="ts">

const languageSelects = document.querySelectorAll('.lang-select');
const selectedLangs = document.querySelectorAll('.selected-lang');
const dropdowns = document.querySelectorAll('.dropdown');
const arabicOptions = document.querySelectorAll('.ar');
const englishOptions = document.querySelectorAll('.en');

languageSelects.forEach((languageSelect, index) => {

    const dropdown = dropdowns[index] as HTMLElement;
    const selectedLang = selectedLangs[index] as HTMLElement;
    const arabicOption = arabicOptions[index] as HTMLElement;
    const englishOption = englishOptions[index] as HTMLElement;

    languageSelect.addEventListener('click', function () {
        dropdown.style.height = '30px';
        dropdown.classList.toggle('active');

        if (dropdown.classList.contains('active')) {
            dropdown.style.height = '54px';
        } else {
            dropdown.style.height = "0px";
        }

    });

    arabicOption.addEventListener('click', function () {
        if (!arabicOption.classList.contains('active')) {
            arabicOption.classList.add('active');
            selectedLangs.forEach(lang => lang.textContent = 'ع');
            englishOptions.forEach(option => option.classList.remove('active'));
            const href = arabicOption.getAttribute('href');
            if (href) {
                window.location.href = href;
            }
        }
    });

    englishOption.addEventListener('click', function () {
        if (!englishOption.classList.contains('active')) {
            arabicOptions.forEach(option => option.classList.remove('active'));
            selectedLangs.forEach(lang => lang.textContent = 'En');
            englishOptions.forEach(option => option.classList.add('active'));
            const href = englishOption.getAttribute('href');
            if (href) {
                window.location.href = href;
            }
        }
    });

});
</script>
<template>

</template>