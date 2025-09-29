console.log("JavaScript wird geladen...");

// Copy-Funktion
function copyCode(btn){
    const code = btn.previousElementSibling.innerText;
    if (!navigator.clipboard) {
        const textArea = document.createElement('textarea');
        textArea.value = code;
        document.body.appendChild(textArea);
        textArea.select();
        try {
            document.execCommand('copy');
            const originalText = btn.innerText;
            btn.innerText = 'Kopiert!';
            btn.style.background = '#218838';
            setTimeout(() => {
                btn.innerText = originalText;
                btn.style.background = '#28a745';
            }, 1500);
        } catch (err) {
            console.error('Fehler beim Kopieren:', err);
            alert('Kopieren fehlgeschlagen!');
        }
        document.body.removeChild(textArea);
        return;
    }
    
    navigator.clipboard.writeText(code).then(() => {
        const originalText = btn.innerText;
        btn.innerText = 'Kopiert!';
        btn.style.background = '#218838';
        setTimeout(() => {
            btn.innerText = originalText;
            btn.style.background = '#28a745';
        }, 1500);
    }).catch(err => {
        console.error('Fehler beim Kopieren:', err);
        alert('Kopieren fehlgeschlagen!');
    });
}

// Warten bis DOM geladen ist
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM geladen, initialisiere JavaScript...");
    
    const buttons = document.querySelectorAll(".category-btn");
    const snippets = document.querySelectorAll(".snippet");
    const searchInput = document.getElementById("search-input");
    const searchBtn = document.getElementById("search-btn");
    const clearBtn = document.getElementById("clear-btn");
    
    console.log(`Gefunden: ${buttons.length} Buttons, ${snippets.length} Snippets`);
    
    // Funktion zum Filtern der Snippets
    function filterSnippets(category, searchTerm) {
        console.log(`Filter: Kategorie='${category}', Suche='${searchTerm}'`);
        let visibleCount = 0;
        
        snippets.forEach(snippet => {
            const categoryMatch = category === "all" || snippet.getAttribute("data-category") === category;
            
            let searchMatch = true;
            if (searchTerm) {
                const title = snippet.querySelector('h2').innerText.toLowerCase();
                const code = snippet.querySelector('pre code').innerText.toLowerCase();
                searchMatch = title.includes(searchTerm) || code.includes(searchTerm);
            }
            
            if (categoryMatch && searchMatch) {
                snippet.classList.remove("hide");
                snippet.classList.add("show");
                visibleCount++;
            } else {
                snippet.classList.add("hide");
                snippet.classList.remove("show");
            }
        });
        
        console.log(`${visibleCount} Snippets sichtbar`);
    }
    
    // Kategorie-Filter Event Listener
    buttons.forEach(btn => {
        btn.addEventListener("click", function() {
            console.log(`Button geklickt: ${this.getAttribute("data-category")}`);
            
            // Aktiven Button markieren
            buttons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            const cat = this.getAttribute("data-category");
            const searchTerm = searchInput.value.toLowerCase().trim();
            filterSnippets(cat, searchTerm);
        });
    });
    
    // Such-Event Listener
    function performSearch() {
        const searchTerm = searchInput.value.toLowerCase().trim();
        const activeCategory = document.querySelector('.category-btn.active')?.getAttribute('data-category') || 'all';
        filterSnippets(activeCategory, searchTerm);
    }
    
    // Event Listener für Suche
    searchInput.addEventListener("input", performSearch);
    searchInput.addEventListener("keypress", function(e) {
        if (e.key === "Enter") {
            performSearch();
        }
    });
    
    searchBtn.addEventListener("click", performSearch);
    
    // Clear Button
    clearBtn.addEventListener("click", function() {
        searchInput.value = '';
        performSearch();
    });
    
    // Standard: Alle anzeigen beim Laden
    const allBtn = document.querySelector('[data-category="all"]');
    if (allBtn) {
        allBtn.click();
        console.log("'Alle' Button aktiviert");
    } else {
        console.error("'Alle' Button nicht gefunden!");
    }
});