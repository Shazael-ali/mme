<script setup lang="ts">

  const quests = document.querySelectorAll('.quest');
  const answs = document.querySelectorAll('.answer');
  const faqs = document.querySelectorAll('.faq-quest');

  quests.forEach((quest, index) => {
    quest.addEventListener('click', function() {
      const answ = answs[index] as HTMLElement;
      const faq = faqs[index];

      answ.classList.toggle('active');
      quest.classList.toggle('active');
      faq.classList.toggle('active');

      quests.forEach((otherQuest, otherIndex) => {
        if (otherIndex !== index) { // Compare the indices
          const otherAnsw = answs[otherIndex]as HTMLElement;
          const otherFaq = faqs[otherIndex];

          otherAnsw.classList.remove('active');
          otherQuest.classList.remove('active');
          otherFaq.classList.remove('active');
          otherAnsw.style.height = "0px";
        }
      });

      if (answ.classList.contains('active')) {
        const height = answ.scrollHeight + 20;
        answ.style.height = height + "px";
      } else {
        answ.style.height = "0px";
      }
    });
  });

</script>