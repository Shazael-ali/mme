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

  languageSelect.addEventListener('click', function() {
    dropdown.style.height = '30px';
    dropdown.classList.toggle('active');
    
    if (dropdown.classList.contains('active')) {    
      dropdown.style.height = '54px';
    } else {
      dropdown.style.height = "0px";
    }

  });

  arabicOption.addEventListener('click', function() {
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

  englishOption.addEventListener('click', function() {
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
<!-- {# <script>
    document.addEventListener("DOMContentLoaded", function() {
    const languageSelect = document.querySelector('.lang-select2');
    const selectedLang = document.querySelector('.selected-lang2');
    const dropdown = document.querySelector('.dropdown2');
    const arabicOption = document.querySelector('.ar2');
    const englishOption = document.querySelector('.en2');

    languageSelect.addEventListener('click', function() {
      dropdown.style.height = '30px';
      dropdown.classList.toggle('active');

      if (dropdown.classList.contains('active')) {
          dropdown.style.height = '54px';
      } else {
          dropdown.style.height = "0px";
      }

      arabicOption.addEventListener('click', function() {
          if (!arabicOption.classList.contains('active')) {
              arabicOption.classList.add('active');
              selectedLang.textContent = 'ع';
              englishOption.classList.remove('active');
              arabicOption.setAttribute('href', '{{ url.current({language: "ar"}) }}');
              changeLanguage(arabicOption.getAttribute('href'));
          }     
      });
      englishOption.addEventListener('click', function() {
      if (!englishOption.classList.contains('active')) {
           arabicOption.classList.remove('active');
           selectedLang.textContent = 'En';
           englishOption.classList.add('active');
           englishOption.setAttribute('href', '{{ url.current({language: "en"}) }}');
           changeLanguage(englishOption.getAttribute('href'));
       }
      });
      function changeLanguage(url) {   
         window.location.href = url;
      } 
   });
   });
 </script> #} -->