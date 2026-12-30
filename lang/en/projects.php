<?php

return [
    'inventory-manager' => [
        'name' => 'Inventory Manager',
        'summary' => 'Stock control where every balance is the result of a history that is only ever added to.',
        'image' => 'Overview page listing the products to restock and the latest movements',
        'problem' => 'A stock spreadsheet shows a number but not how it got there. Two people can take the last item at once, and a retried integration can subtract it twice.',
        'solution' => 'Receipts, issues and counts go into an append-only ledger, from the pages or from an API. Managers get reports and a daily email with what is running low.',
        'decisions' => [
            'One class records every movement. It locks the product, checks the balance, and saves the movement and the new balance together.',
            'API requests carry an idempotency key, so a retry returns the first movement instead of recording another.',
            'I tested the lock with 20 simultaneous issues of a product with 10 units: 10 were accepted and 10 refused.',
        ],
        'limits' => 'One warehouse, whole units only, and stock value at the current cost rather than an average.',
    ],
    'whatsapp-dashboard' => [
        'name' => 'WhatsApp Dashboard',
        'summary' => 'Connects WhatsApp numbers by QR code and sends messages through an external API.',
        'image' => 'Dashboard overview with the state of each WhatsApp connection',
        'problem' => 'Teams with several numbers need to see which ones are connected and send messages without calling the API by hand.',
        'solution' => 'Administrators manage users and connections; operators consult contacts and send text, media and documents.',
        'decisions' => [
            'The application depends on an interface with two versions: the real API and a demo with made-up data, so anyone can try it without a phone.',
            'An API failure is shown as a failure. It never appears as an empty list or as a message sent.',
        ],
        'limits' => 'It uses Baileys, which is not an official Meta product. For business-critical use, the official platform is the better choice.',
    ],
    'fleet-app' => [
        'name' => 'Fleet Management App',
        'summary' => 'A mobile app for drivers, workshops and managers to handle vehicle checks and repairs.',
        'image' => 'Four phone screens of the fleet app',
        'problem' => 'Vehicle checks, repair quotes and approvals pass through people who are rarely at a desk.',
        'solution' => 'Each of four roles sees its own tasks: drivers fill in checklists, workshops send quotes, managers approve them.',
        'decisions' => [
            'A double tap cannot send a form twice, and an approval asks for confirmation with the total.',
            'The error messages separate a refusal by the server from a lack of connection.',
            'The demo mode uses the same screens and changes only the client that talks to the server.',
        ],
        'limits' => 'It needs a connection: there is no offline queue yet.',
    ],
    'fiscal-os' => [
        'name' => 'FiscalOS',
        'summary' => 'Reads Brazilian tax files and estimates how removing one tax from the base changes two others.',
        'image' => 'Audit page comparing revenue with the calculation base',
        'problem' => 'Checking whether ICMS was left in the PIS and COFINS base means comparing thousands of lines from two different government file formats.',
        'solution' => 'It reads the files, totals them by month, branch and operation, points out where the numbers disagree, and exports CSV, Excel and PDF.',
        'decisions' => [
            'The layout of some records changed over the years, so the audit identifies each version before reading its fields.',
            'The reading rules have tests with small made-up files, because a shifted column gives a plausible but wrong number.',
        ],
        'limits' => 'The results are estimates to support an accountant’s review, not tax advice.',
    ],
    'video-library' => [
        'name' => 'Video Library',
        'summary' => 'A searchable catalogue of videos with a documented API and two access levels.',
        'image' => 'Video catalogue with search and category filter',
        'problem' => 'Links to useful videos get lost in chats, with no category and no search.',
        'solution' => 'People search, filter and watch on the same page. Administrators also manage users.',
        'decisions' => [
            'The same schemas validate requests, shape responses and generate the API documentation, so the three cannot drift apart.',
            'The YouTube player loads only after a click, which keeps the page light and avoids tracking by default.',
        ],
        'limits' => 'Any signed-in user can edit the catalogue, and there is no password recovery yet.',
    ],
    'domain-manager' => [
        'name' => 'Domain Manager',
        'summary' => 'Tracks domain names by company and warns before they expire.',
        'image' => 'Dashboard with the domains that expire soon',
        'problem' => 'An expired domain takes a company’s site and email down, and the registrar’s warning often goes to someone who has left.',
        'solution' => 'A list by company and expiration date, with email reminders 30, 7 and 1 day before, and on the day.',
        'decisions' => [
            'It has few moving parts on purpose: server-rendered pages, SQLite and one scheduled command.',
        ],
        'limits' => 'Dates are typed in; it does not look them up at the registrar.',
    ],
];
