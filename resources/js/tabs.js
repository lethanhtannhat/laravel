// resources/js/tabs.js

/**
 * Handles the logic for switching between different tabs (e.g., User, Stock).
 * @param {Event} evt - The click event.
 * @param {string} tabName - The ID of the tab content element to display.
 */
export function openTab(evt, tabName) {
    var i, tabcontent, tablinks;
    
    // Hide all tab content panes
    tabcontent = document.getElementsByClassName("tab-pane");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].classList.remove('active');
    }
    
    // Remove the 'active' class from all menu links
    tablinks = document.getElementsByClassName("nav-link");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].classList.remove('active');
    }
    
    // Show the current tab and add the 'active' class to the link
    document.getElementById(tabName).classList.add('active');
    evt.currentTarget.classList.add('active');
}