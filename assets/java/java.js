document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll(".section");
    let currentIndex = 0;
    let scrolling = false;
    let userScrolled = false;

    function scrollToSection(index) {
        if (index < sections.length) {
            scrolling = true;
            sections[index].scrollIntoView({ behavior: "smooth" });

            setTimeout(() => {
                sections[index].classList.add("visible");
                scrolling = false;
            }, 1000); // Trigger animations after scroll ends
        }
    }

    function autoScroll() {
        if (userScrolled) return; // Stop auto-scroll if user interacts

        if (currentIndex < sections.length) {
            scrollToSection(currentIndex);

            setTimeout(() => {
                currentIndex++;
                if (currentIndex < sections.length) {
                    autoScroll();
                }
            }, 4000); // Pause 4s before moving to next section
        }
    }

    setTimeout(autoScroll, 2000); // Start auto-scroll after 2s

    // Detect manual scroll (stop auto-scroll)
    window.addEventListener("wheel", () => userScrolled = true);
    window.addEventListener("touchmove", () => userScrolled = true);

    // Trigger animations when section enters viewport
    window.addEventListener("scroll", function () {
        sections.forEach((section) => {
            const rect = section.getBoundingClientRect();
            const windowHeight = window.innerHeight;

            if (rect.top >= 0 && rect.bottom <= windowHeight) {
                section.classList.add("visible");
            }
        });
    });
});




function toggleMenu() {
  document.querySelector(".nav-links").classList.toggle("show");
}


document.addEventListener("DOMContentLoaded", function () {
    const sections = document.querySelectorAll(".section"); 
    let currentIndex = 0;

    function scrollToNextSection() {
        if (currentIndex < sections.length) {
            sections[currentIndex].scrollIntoView({ behavior: "smooth" });

            setTimeout(() => {
                currentIndex++;
                if (currentIndex < sections.length) {
                    scrollToNextSection();
                }
            }, 4000); // Pause for 4 seconds before scrolling to the next section
        }
    }

    // Start scrolling after 2 seconds delay
    setTimeout(scrollToNextSection, 2000);
});



function toggleMenu() {
  document.querySelector(".nav-links").classList.toggle("show");
}


document.addEventListener("DOMContentLoaded", function() {
  fetch("nav.html")
      .then(response => response.text())
      .then(data => document.body.insertAdjacentHTML("afterbegin", data))
      .then(() => {
          // Activate mobile menu
          document.querySelector(".hamburger").addEventListener("click", function() {
              document.querySelector(".nav-links").classList.toggle("show");
          });
      });
});







