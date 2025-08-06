export default {
    init() {
        // Account Fields feature initialization
        console.log('Gold Cart: Account Fields initialized');
        
        // Add phone field validation
        this.initPhoneValidation();
    },
    
    initPhoneValidation() {
        const phoneField = document.getElementById('billing_phone');
        
        if (phoneField) {
            // Format phone number on input
            phoneField.addEventListener('input', (e) => {
                let value = e.target.value.replace(/\D/g, '');
                
                // Format as (XXX) XXX-XXXX
                if (value.length > 0) {
                    if (value.length <= 3) {
                        value = `(${value}`;
                    } else if (value.length <= 6) {
                        value = `(${value.slice(0, 3)}) ${value.slice(3)}`;
                    } else {
                        value = `(${value.slice(0, 3)}) ${value.slice(3, 6)}-${value.slice(6, 10)}`;
                    }
                }
                
                e.target.value = value;
            });
            
            // Validate on blur
            phoneField.addEventListener('blur', (e) => {
                const value = e.target.value.replace(/\D/g, '');
                
                if (value.length > 0 && value.length !== 10) {
                    phoneField.setCustomValidity('Please enter a valid 10-digit phone number');
                } else {
                    phoneField.setCustomValidity('');
                }
            });
        }
    }
};