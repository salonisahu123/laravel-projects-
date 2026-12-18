const dns = require('dns');

dns.lookup('cpc.parivesh.nic.in', (error, address) => {
    if (error) {
        console.log(JSON.stringify({
            success: false,
            error: error.message,
        }));

        process.exit(1);
    }

    console.log(JSON.stringify({
        success: true,
        address,
    }));
});