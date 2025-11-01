  const links = document.querySelectorAll('.panel-link');
    const sections = document.querySelectorAll('.content-section');

    links.forEach(link => {
      link.addEventListener('click', (e) => {
        e.preventDefault();
        const sectionId = link.getAttribute('data-section');

        // Remove active from all sections
        sections.forEach(section => section.classList.remove('active'));

        // Add active to the clicked section
        const activeSection = document.getElementById(sectionId);
        if (activeSection) activeSection.classList.add('active');
      });
    });