function shareFallback(data) {
    // Add your code here to provide an alternative sharing option,
    // such as displaying instructions or using a different sharing mechanism.
    console.log('Alternative sharing option:', data);
}
$(document).ready(function() {
    $('#shareButton').click(function() {
        /*const linkData = {
            title: 'My App',
            url: 'https://gwpacific.com',
            text: 'Check out this amazing app!',
        };

        console.log(navigator.share);
        if (navigator.share) {
            navigator.share(linkData)
                .then(() => {
                    // Link shared successfully
                    alert('Shortcut link created!');
                })
                .catch((error) => {
                    // Error occurred while sharing
                    alert('Failed to create shortcut link:');
                });
        } else {
            // Web Share API not supported
            shareFallback(linkData);
            alert('Web Share API is not supported in this browser.');
        }*/
        createDesktopShortcut();
    });

});


function createDesktopShortcut() {
    if (navigator.userAgent.indexOf("Win") !== -1) {
        // Windows platform
        alert("To create a shortcut on your desktop:\n\n1. Resize the browser window so you can see both your desktop and the browser window.\n2. Click on the website's favicon (the small icon next to the URL in the address bar) and drag it to the desktop.\n3. Release the mouse button to create the shortcut icon.");
    } else if (navigator.userAgent.indexOf("Mac") !== -1) {
        // macOS platform
        alert("To create a shortcut on your desktop:\n\n1. Resize the browser window so you can see both your desktop and the browser window.\n2. Click and hold the website's favicon (the small icon next to the URL in the address bar).\n3. While still holding the mouse button, drag the favicon to your desktop.\n4. Release the mouse button to create the shortcut icon.");
    } else {
        // Unsupported platform
        alert("Creating a shortcut on your desktop is not supported on your platform. Please refer to your browser's documentation for alternative options.");
    }
}
