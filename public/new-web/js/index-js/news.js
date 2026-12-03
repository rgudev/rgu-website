document.addEventListener("DOMContentLoaded", () => {
    const newsData = [

        {
            date: "Guwahati, November 26, 2026",
            title: "Royal Global University Celebrates Cake Mixing Ceremony",
            desc: "The Royal School of Hotel Management (RSHM) of The Assam Royal Global University (RGU) celebrated the festive spirit of Christmas with its annual Cake Mixing Ceremony 2026 on Thursday at the university campus.",
            img: "/new-web/assets/media-corner/media/nov/4.jpeg",
            link: "/royal-global-university-celebrates-cake-mixing-ceremony",
        },
        {
            date: "Guwahati, November 26, 2026",
            title: "National Conference on Cryptogamic Diversity Begins at Royal Global University",
            desc: "A two-day National Conference on “Cryptogamic Diversity, Conservation and Sustainable Utilization” commenced today at The Assam Royal Global University (RGU), bringing together eminent scientists, academicians, researchers and students to discuss emerging developments in the study, conservation and sustainable utilisation of cryptogamic organisms.",
            img: "/new-web/assets/media-corner/media/nov/2.jpeg",
            link: "/national-conference-on-cryptogamic-diversity-begins-at-royal-global-university",
        },
        {
            date: "Guwahati, November 18, 2026",
            title: "Historians and Scholars Gather at Royal Global University for 45th NEIHA Session",
            desc: "The 45th Session of the North East India History Association (NEIHA) commenced today at The Assam Royal Global University (RGU), bringing together eminent historians, academicians, researchers and scholars from across the Northeast, other parts of India and abroad for three days of intellectual deliberations on diverse aspects of history.",
            img: "/new-web/assets/media-corner/nov/p3/4.jpeg",
            link: "/historians-and-scholars-gather-at-royal-global-university-for-45th-neiha-session",
        },
        {
            date: "Guwahati, November 17, 2026",
            title: "Keeping Zubeen Garg’s Spirit Alive: Royal Global University symposium explores the future of ZG Consciousness",
            desc: "The two-day symposium titled ‘ZG Consciousness’ concluded today at The Assam Royal Global University (RGU). Organised by the Dr Bhupen Hazarika Centre for Creativity and the Department of Geography and Geoinformatics of RGU...",
            img: "/new-web/assets/media-corner/nov/p2/2.jpeg",
            link: "/keeping-zubeen-gargs-spirit-alive-royal-global-university-symposium-explores-the-future-of-zg-consciousness",
        },
        {
            date: "Guwahati, November 16, 2026",
            title: "ZG Consciousness Symposium begins at Royal Global University",
            desc: "A two-day symposium titled ‘ZG Consciousness’ began today at The Assam Royal Global University (RGU), providing an academic and cultural platform to reflect on the enduring legacy, socio-cultural impact and philosophical vision of Zubeen Garg.",
            img: "/new-web/assets/media-corner/nov/p1/1.jpeg",
            link: "/zg-consciousness-symposium-begins-at-royal-global-university",
        },
        {
            date: "Guwahati, November 14, 2026",
            title: "Consensio 2026 concludes at Royal Global University with over 1,600 participants across 30+ events",
            desc: "Consensio 2026, the annual flagship techno-management and cultural festival of The Assam Royal Global University (RGU), concluded today after two days of vibrant competitions, performances and creative celebrations. Held on November 13 and 14 under the theme ‘SuperBloom’, the festival witnessed participation from over 1,600 students competing in more than 30 events across diverse disciplines.",
            img: "/new-web/assets/media-corner/nov/con/2.JPG",
            link: "/consensio-2026-concludes-at-royal-global-university-with-over-1600-participants-across-30-events",
        },
        {
            date: "Guwahati, November 10, 2026",
            title: "45th Session of NEIHA begins on 18 November at Royal Global University",
            desc: "The Assam Royal Global University is organising the forty-fifth session of the North East India History Association (NEIHA) this year on 18th, 19th and 20th of November 2026. It will be a three-day international event featuring intellectual discourses in the field of history.",
            img: "/mobile-assets/rgu-blog/blog2.jpeg",
            link: "/45th-session-of-neiha-begins-on-18-november-at-royal-global-university",
        },
        {
            date: "Guwahati, November 5, 2026",
            title: "Bhupen Hazarika projected the overlooked pains of the exploited: Prof Alak Kumar Buragohain",
            desc: "RGU launches indigenous software ‘SonicDiff’ to advance research and preservation of Assam’s musical heritage",
            img: "/mobile-assets/ads/nov/1.jpeg",
            link: "/rgu-launches-indigenous-software-sonicdiff-to-advance-research-and-preservation-of-assams-musical-heritage",
        },
        {
            date: "Guwahati, October 31, 2026",
            title: "“This Is the Time for India”: Sajjan Jindal Tells Royal Global University Graduates to Embrace Opportunities with Hard Work and Honesty",
            desc: "Calling the present moment a defining period in India’s growth story, Sri Sajjan Jindal, Chairman and Managing Director of the JSW Group, urged graduating students of The Assam Royal Global University (RGU) to seize the opportunities ahead with dedication, hard work and honesty.",
            img: "/new-web/assets/media-corner/nov/3.jpeg",
            link: "/this-is-the-time-for-india-sajjan-jindal-tells-royal-global-university-graduates-to-embrace-opportunities-with-hard-work-and-honesty",
        },
        {
            date: "Guwahati, October 30, 2026",
            title: "Sixth Convocation of Royal Global University Concludes, 1609 Graduates Awarded Degrees",
            desc: "The Sixth Convocation of The Assam Royal Global University (RGU) was held today in the presence of a galaxy of eminent dignitaries. Altogether 1,609 graduates were awarded degrees, of which 45 were awarded the Ph.D. degrees, 832 undergraduate degrees, 685 postgraduate degrees, and 47 were awarded diplomas. Honoris Causa Degrees were conferred upon five distinguished personalities—Doctor of Science (D.Sc.) to Dr. Ashok Seth, Padma Bhushan awardee & Chairman, Fortis Escorts Heart Institute; Doctor of Letters (D.Litt.) to Smt. Sudha Murty, Padma Bhushan awardee, MP, Rajya Sabha, and renowned author, philanthropist and educator; Sri Sajjan Jindal, Chairman and Managing Director, JSW Group; Sri Devajit Saikia, Advocate General of Assam and Secretary, BCCI; and Doctor of Literature (D.Litt.) to Sri William Dalrymple, eminent historian, author and public intellectual.",
            img: "/mobile-assets/media-corner/2026/nov/2.jpeg",
            link: "/sixth-convocation-of-royal-global-university-concludes-1609-graduates-awarded-degrees",
        },
        {
            date: "Guwahati, October 10, 2026",
            title: "Synthesis 2026: Royal Global University’s Fashion Designers Take Centre Stage",
            desc: "The Royal School of Fashion Design and Technology (RSFT) of The Assam Royal Global University (RGU) celebrated the creativity and talent of its graduating designers through ‘Synthesis 2026 – A Graduation Design Showcase’, held at the Royal Garden on the university campus on Friday.",
            img: "/mobile-assets/media-corner/2026/oct/2/1.jpeg",
            link: "/synthesis-2026-royal-global-university-s-fashion-designers-take-centre-stage",
        },
        {
            date: "Guwahati, October 8, 2026",
            title: "3 RGU Teachers amongst World’s Top 2% Scientists & 13 among the Top 1,000 Global Scholars",
            desc: "Three faculty members of The Assam Royal Global University (RGU) have been named among the World’s Top 2% Scientists for 2026 in the global ranking published by published by Elsevier and Stanford University databases, on October 7.",
            img: "/mobile-assets/media-corner/2026/oct/1/frame.png",
            link: "/3-rgu-teachers-amongst-worlds-top-2-scientists-13-among-the-top-1000-global-scholars",
        },

        {
            date: "Guwahati, October 3, 2026",
            title: "6th Convocation of Royal Global University on 30th October",
            desc: "The Assam Royal Global University (RGU) will hold its 6th Convocation on Friday, October 30, 2026, marking another significant milestone in the academic journey of the University. The Convocation will be presided over by Sri Lakshman Prasad Acharya, Hon’ble Governor of Assam and the Visitor of RGU.",
            img: "/mobile-assets/rgu-blog/blog2.jpeg",
            link: "/6th-convocation-of-royal-global-university-on-30th-october",
        },
        {
            date: "Guwahati, September 30, 2026",
            title: "‘Royal Herald’ gives aspiring journalists a platform to find their voice: Dr P J Baruah",
            desc: "The second edition of Royal Herald, the journal of the Royal School of Communication (RSCOM), The Assam Royal Global University (RGU), was released at a function held at the university campus here today, with Dean Dr Prasanta Jyoti Baruah highlighting the publication’s role in nurturing the journalistic and creative abilities of young media students.",
            img: "/mobile-assets/media-corner/2026/sep/9/1.jpeg",
            link: "/royal-herald-gives-aspiring-journalists-a-platform-to-find-their-voice-dr-p-j-baruah",
        },
        {
            date: "Guwahati, September 29, 2026",
            title: "River Talks: Sabdakalpa 3rd Edition held at Royal Global University",
            desc: "The Assam Royal Global University held the 3rd edition of River Talks: Sabdakalpa on 25th September in the university premises.",
            img: "/mobile-assets/media-corner/2026/sep/8/3.jpeg",
            link: "/river-talks-sabdakalpa-3rd-edition-held-at-royal-global-university",
        },

        {
            date: "Guwahati, September 25, 2026",
            title: "Royal Global University Signs MoU with Assam Rifles",
            desc: "Strengthening its commitment to nation-building through education and supporting the families of defence personnel, The Assam Royal Global University (RGU) signed a Memorandum of Understanding (MoU) with the Assam Rifles at the Headquarters Directorate General Assam Rifles (HQ DGAR), Laitkor, Shillong.",
            img: "/mobile-assets/media-corner/2026/sep/7/2.jpeg",
            link: "/royal-global-university-signs-mou-with-assam-rifles",
        },
        {
            date: "Guwahati, September 23, 2026",
            title: "High-Level India–Thailand Dialogue held at Royal Global University",
            desc: "Asian Confluence, a Shillong-based think tank, in collaboration with the Department of Political Science and Public Administration of The Assam Royal Global University (RGU), organised a session of the Brahmaputra–Chao Phraya Dialogue at the university campus yesterday, bringing together distinguished policymakers, diplomats, academics and experts from India and Thailand to explore new avenues of engagement between the Northeast and Thailand.",
            img: "/mobile-assets/media-corner/2026/sep/6/3.jpeg",
            link: "/high-level-india-thailand-dialogue-held-at-royal-global-university",
        },
        {
            date: "Guwahati, September 22, 2026",
            title: "Royal Global University Observes ‘Green Day’",
            desc: "The 63rd Birthday of Dr. Ashok Kumar Pansari, Chancellor of The Assam Royal Global University (RGU), was observed today as a day of service, compassion and environmental responsibility, with activities focused on giving back to society and nature rather than conventional celebrations.",
            img: "/mobile-assets/media-corner/2026/sep/5/1.jpeg",
            link: "/royal-global-university-observes-green-day",
        },
    ];

    // ================= 2. DOM ELEMENTS =================
    const cardsContainer = document.getElementById("newsCardsContainer");
    const dynamicContent = document.getElementById("dynamicContentWrapper");
    const newsTitle = document.getElementById("newsTitle");
    const newsDate = document.getElementById("newsDate");
    const newsDesc = document.getElementById("newsDesc");
    const newsImage = document.getElementById("newsImage");
    const newsLink = document.getElementById("newsLink");

    // ================= 3. RENDER CARDS & FUNCTIONALITY =================

    // Function to update the featured section with animations
    const updateFeaturedNews = (data) => {
        dynamicContent.classList.add("fading-out");
        newsImage.classList.add("img-fading-out");

        setTimeout(() => {
            newsTitle.textContent = data.title;
            newsDate.textContent = data.date;
            newsDesc.textContent = data.desc;
            newsImage.src = data.img;
            newsLink.href = data.link;

            dynamicContent.classList.remove("fading-out");
            newsImage.classList.remove("img-fading-out");
        }, 300);
    };

    // Render Cards Dynamically
    newsData.forEach((item, index) => {
        // Create the anchor element
        const card = document.createElement("a");
        card.href = item.link;
        card.className = `rgu-news-card ${index === 0 ? "active" : ""}`; // Set first item active

        // Insert inner HTML
        card.innerHTML = `
                <div class="rgu-news-card-date">${item.date}</div>
                <div class="rgu-news-card-title">${item.title}</div>
            `;

        // Add click event to update featured news
        card.addEventListener("click", function (e) {
            e.preventDefault();
            if (this.classList.contains("active")) return;

            // Remove 'active' class from all siblings
            const allCards = cardsContainer.querySelectorAll(".rgu-news-card");
            allCards.forEach((c) => c.classList.remove("active"));

            // Add 'active' class to clicked card
            this.classList.add("active");

            // Update featured view using array index
            updateFeaturedNews(newsData[index]);
        });

        // Append to DOM
        cardsContainer.appendChild(card);
    });

    // Initialize the featured news with the first item on page load
    if (newsData.length > 0) {
        updateFeaturedNews(newsData[0]);
    }

    // ================= 4. SLIDER CONTROLS =================
    const newsSlider = document.querySelector(".rgu-news-cards");

    document.querySelector(".rgu-news-next")?.addEventListener("click", () => {
        newsSlider.scrollBy({ left: 322, behavior: "smooth" });
    });

    document.querySelector(".rgu-news-prev")?.addEventListener("click", () => {
        newsSlider.scrollBy({ left: -322, behavior: "smooth" });
    });
});
