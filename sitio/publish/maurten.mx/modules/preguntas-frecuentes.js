axios.defaults.headers.common['token'] = global_token;

var appFAQ = new Vue(
{
    el: '#vue-faq-content',
    data:
    {
        activeTab: 'tab-29',
        windowHash: window.location.hash || '#tab-29'
    },

    mounted()
    {
        this.checkHashOnLoad();
        window.addEventListener('hashchange', this.handleHashChange);
    },

    beforeDestroy()
    {
        window.removeEventListener('hashchange', this.handleHashChange);
    },

    methods:
    {
        checkHashOnLoad()
        {
            if(this.windowHash)
            {
                this.activateTab(this.windowHash.substring(1));
            }
        },

        handleHashChange()
        {
            this.windowHash = window.location.hash;
            if(this.windowHash)
            {
                this.activateTab(this.windowHash.substring(1));
            }
        },

        activateTab(tabId)
        {
            this.activeTab = tabId;
            if(typeof jQuery !== 'undefined')
            {
                jQuery(`.nav-tabs a[href="#${tabId}"]`).tab('show');
            }
            else if(typeof bootstrap !== 'undefined')
            {
                const tabLink = document.querySelector(`.nav-tabs a[href="#${tabId}"]`);
                if(tabLink)
                {
                    const tab = new bootstrap.Tab(tabLink);
                    tab.show();
                }
            }
            setTimeout(() =>
            {
                const targetElement = document.querySelector(`#${tabId}`);
                if(targetElement)
                {
                    targetElement.scrollIntoView(
                    {
                        behavior: 'smooth'
                    });
                }
            }, 100);
        },

        changeTab(tabId)
        {
            window.location.hash = tabId;
            this.activeTab = tabId;
        }
    }
});
