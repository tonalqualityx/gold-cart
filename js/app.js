import premiumProducts from '../features/premium-products/js/index.js';
import accountFields from '../features/account-fields/js/index.js';
import memberStatus from '../features/member-status/js/index.js';
import memberMessages from '../features/member-messages/js/index.js';
import accountIndicator from '../features/account-indicator/js/index.js';

document.addEventListener('DOMContentLoaded', () => {
    // Initialize only if functions exist
    if (typeof premiumProducts !== 'undefined' && premiumProducts.init) {
        premiumProducts.init();
    }
    if (typeof accountFields !== 'undefined' && accountFields.init) {
        accountFields.init();
    }
    if (typeof memberStatus !== 'undefined' && memberStatus.init) {
        memberStatus.init();
    }
    if (typeof memberMessages !== 'undefined' && memberMessages.init) {
        memberMessages.init();
    }
    if (typeof accountIndicator !== 'undefined' && accountIndicator.init) {
        accountIndicator.init();
    }
});