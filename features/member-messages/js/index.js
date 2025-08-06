export default {
    init() {
        // Member Messages feature initialization
        console.log('Gold Cart: Member Messages initialized');
        
        // Initialize message editor enhancements
        this.initMessageEditor();
    },
    
    initMessageEditor() {
        // Add character counter to message textareas
        const textareas = document.querySelectorAll('textarea[name^="indgc_message_"]');
        
        textareas.forEach(textarea => {
            const counter = document.createElement('div');
            counter.className = 'indgc-char-counter';
            counter.style.fontSize = '12px';
            counter.style.color = '#666';
            counter.style.marginTop = '5px';
            
            const updateCounter = () => {
                const length = textarea.value.length;
                counter.textContent = `${length} characters`;
            };
            
            textarea.addEventListener('input', updateCounter);
            textarea.parentNode.insertBefore(counter, textarea.nextSibling);
            updateCounter();
        });
    }
};