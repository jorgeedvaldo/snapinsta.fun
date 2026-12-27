<?php

return [
    'nav' => 'Guides',
    'title' => 'Instagram Guides and Free Creator Tools | SnapInsta.fun',
    'desc' => 'Practical guides on image sizes, captions, video quality, backups, permissions and account security, with a free photo resizer and caption counter.',
    'h1' => 'Instagram guides and creator tools',
    'sub' => 'Clear, practical help for publishing better posts, protecting your account and keeping your own work safe.',
    'home_h' => 'Guides and creator tools',
    'home_text' => 'Publishing your own photos and videos? These guides explain the details that make a visible difference, and two of them include a free tool that runs in your browser.',
    'all' => 'See all guides',
    'more' => 'Keep reading',
    'has_tool' => 'Includes a free tool',
    'sources' => 'Official sources',
    'published' => 'Published :date',

    'resizer' => [
        'h' => 'Photo resizer for Instagram',
        'text' => 'Choose a photo of yours and a format. The image is processed inside your browser and is never uploaded to our server.',
        'file' => 'Photo',
        'format' => 'Format',
        'formats' => ['portrait' => 'Portrait 4:5', 'tall' => 'Tall portrait 3:4', 'square' => 'Square 1:1', 'landscape' => 'Landscape 1.91:1', 'story' => 'Story / Reel cover 9:16'],
        'fit' => 'How to fit the photo',
        'crop' => 'Fill the frame (crops the edges)',
        'pad' => 'Show the whole photo (adds a white border)',
        'position' => 'Crop position',
        'save' => 'Save JPG',
        'small' => 'This photo is smaller than the chosen format, so it will be enlarged and may look soft.',
        'error' => 'This file could not be opened as an image. Try a JPG, PNG or WebP file.',
        'preview' => 'Preview of the resized photo',
    ],
    'counter' => [
        'h' => 'Caption counter',
        'text' => 'Write or paste your caption. The text stays in your browser.',
        'label' => 'Your caption',
        'chars' => 'Characters (of 2,200)',
        'words' => 'Words',
        'hashtags' => 'Hashtags',
        'mentions' => 'Mentions',
        'preview' => 'First 125 characters, roughly what people see before “more”:',
        'over' => 'The caption is over the 2,200-character limit.',
    ],

    'items' => [
        'sizes' => [
            'title' => 'Instagram Image Sizes: Every Format Explained, with a Free Resizer',
            'desc' => 'Which size to use for Instagram posts, carousels, Stories and Reels covers, what gets cropped in the profile grid, and a free resizer that runs in your browser.',
            'h1' => 'Instagram image sizes: every format explained',
            'lead' => 'If you remember only one number, make it 1080. Export photos 1080 pixels wide, pick the height that suits the picture, and keep anything important away from the edges.',
            'sections' => [
                ['The sizes at a glance', [
                    ['table' => [['Where', 'Ratio', 'Pixels', 'Good for'], [
                        ['Portrait post', '4:5', '1080 × 1350', 'The safest choice for most photos'],
                        ['Tall portrait post', '3:4', '1080 × 1440', 'Phone photos, which are usually 3:4 already'],
                        ['Square post', '1:1', '1080 × 1080', 'Products, logos, graphics'],
                        ['Landscape post', '1.91:1', '1080 × 566', 'Panoramas and wide scenes'],
                        ['Story, Reel, Reel cover', '9:16', '1080 × 1920', 'Anything that fills the screen'],
                    ]]],
                    'Taller formats occupy more of the screen while someone scrolls, which is why 4:5 has been the default recommendation for years. The 3:4 format was added more recently, and some scheduling and advertising tools still stop at 4:5. If you publish through one of those tools, 4:5 avoids surprises.',
                ]],
                ['Resize a photo now', [
                    ['tool' => 'resizer'],
                ]],
                ['What happens when your photo is a different size', [
                    'Instagram does not reject a photo because it is too large. It shrinks it and compresses it again. That second compression is where fine detail such as hair, grass and small text suffers. Sending a file that is already 1080 pixels wide gives Instagram less to change.',
                    'Photos narrower than the format have the opposite problem: they are enlarged, and no software can invent detail that was never recorded. If a picture is only 600 pixels wide, a white border around it at its real size often looks better than stretching it.',
                    'When the shape does not match, the app crops. Deciding the crop yourself, before you upload, is the difference between a composed picture and one where somebody loses the top of their head.',
                ]],
                ['The profile grid crops everything to 3:4', [
                    'Your profile no longer shows squares. Thumbnails are now taller than they are wide, in a 3:4 shape. A square post is therefore trimmed at the left and right in the grid, although it still opens in full when tapped. A 4:5 post loses only a sliver at the sides.',
                    'If you design covers with a title, place the text in the central part of the image and leave a margin of about 10% on every side. It will survive both the grid and the full view.',
                ]],
                ['Safe zones in Stories and Reels', [
                    'A 9:16 image fills the screen, but the interface sits on top of it. The account name covers the top, and the reply field, caption, audio name and buttons cover the bottom and the right-hand side. As a working rule, leave the top 250 pixels and the bottom 340 pixels of a 1080 × 1920 design free of text and faces.',
                    'These numbers are a cautious approximation, because phones and app versions differ. The reliable test is to open the draft on your own phone before publishing.',
                ]],
                ['Export settings that work', [
                    ['ul' => [
                        'Use JPG for photographs, at a quality of around 80 to 90%. Higher values make a bigger file with no visible gain after Instagram compresses it.',
                        'Use PNG for screenshots, charts and flat graphics, where JPG leaves smudges around the letters.',
                        'Export in the sRGB colour profile. Photos in wider profiles can look dull on some screens.',
                        'Sharpen after resizing, not before, and only slightly.',
                        'For a carousel, use one ratio for all the slides: the first one sets the shape of the rest.',
                    ]],
                ]],
            ],
        ],

        'captions' => [
            'title' => 'How to Write Instagram Captions People Read, with a Free Counter',
            'desc' => 'How to structure an Instagram caption: the first line, line breaks, calls to action and hashtags, with worked examples and a free character counter.',
            'h1' => 'How to write Instagram captions people actually read',
            'lead' => 'Most captions fail in the first line. The app hides the rest behind “more”, so the opening has to earn the tap on its own.',
            'sections' => [
                ['Check your caption', [
                    ['tool' => 'counter'],
                ]],
                ['Put the point first', [
                    'A caption can hold 2,200 characters, but in the feed only about the first 125 are visible. Greetings, emoji rows and “New post!” spend that space on nothing. Start with what the reader gets.',
                    ['table' => [['Weak opening', 'Stronger opening'], [
                        ['Hi everyone! Today I want to talk about sourdough…', 'Your sourdough is flat because the dough was too warm.'],
                        ['So happy to finally share this project!', 'This kitchen gained 3 m² without moving a wall.'],
                        ['Some tips for your next trip', 'I packed for 10 days in a 7 kg bag. Here is the list.'],
                    ]]],
                    'All three stronger versions contain a specific detail. Specific details are also what search picks up, since Instagram uses the words in a caption to understand what a post is about.',
                ]],
                ['A structure that works for almost any post', [
                    ['ol' => [
                        'Opening: one sentence with the result, the problem or the surprise.',
                        'Context: who, where or why, in two or three short sentences.',
                        'Substance: the steps, the ingredients, the lesson. Use one line per idea.',
                        'One request: a question people can answer in a few words, or a reason to save the post.',
                    ]],
                    'Ask for one thing only. “Like, comment, share, save and click the link in bio” reads as noise. “Which of the two would you choose?” gets answers, because it takes three seconds to reply.',
                ]],
                ['A worked example', [
                    ['quote' => 'This jacket cost €8 and two hours of my Sunday. I found it at a flea market with a torn lining and one button missing. I replaced the lining with an old shirt, moved the buttons 2 cm to the left and washed it cold, twice. The hardest part was the collar: next time I would steam it before sewing. Would you have kept the original buttons?'],
                    'It opens with numbers, tells a small story, admits a mistake and ends with an easy question. Nothing in it could be pasted under somebody else’s photo, and that is a good test for any caption.',
                ]],
                ['Line breaks and readability', [
                    'Break the text every one or two sentences. On a phone, five lines without a pause already look like a wall. If your line breaks vanish, check for a space left at the end of the line before the break, and avoid editing the caption repeatedly after publishing.',
                    'Avoid the “fancy fonts” produced by copy-and-paste generators. They are not fonts but mathematical symbols that look like letters. Screen readers may spell them out one by one or skip them, and search cannot match them to normal words.',
                ]],
                ['How many hashtags?', [
                    'Fewer than you may think. For years the technical limit was 30. Since late 2025 several publishing tools have reported that Instagram now accepts no more than five on new posts, and older articles still quote 30. Three to five precise hashtags are within either limit.',
                    'Choose words that describe the picture (#sourdoughbread, #lisbonstreetart) instead of giant generic ones (#love, #instagood), where a post disappears within seconds.',
                ]],
            ],
        ],

        'quality' => [
            'title' => 'Why Instagram Videos Look Blurry and How to Fix It',
            'desc' => 'The real causes of blurry Instagram videos, from upload settings to export and lighting, and a checklist to publish sharper Reels.',
            'h1' => 'Why your Instagram videos look blurry, and how to fix it',
            'lead' => 'Instagram compresses every video. You cannot switch that off, but you can send it a file that survives compression well.',
            'sections' => [
                ['First, find out where the quality is lost', [
                    'Play the original file from your phone’s gallery, full screen. If it is already soft, the problem is in the recording. If the original is sharp and the published version is not, the problem is in the export or the upload. If it looks bad only for some viewers, it is probably their connection: Instagram lowers the resolution on slow networks.',
                    ['table' => [['What you see', 'Likely cause', 'What to try'], [
                        ['Soft from the first second to the last', 'Low resolution or a digital zoom', 'Record in 1080p and move closer instead of zooming'],
                        ['Blocks and smears in movement', 'Too much detail for the bitrate', 'Steadier camera, plainer background'],
                        ['Grain in dark areas', 'Not enough light', 'Film near a window or add a lamp'],
                        ['Sharp in the gallery, soft in the app', 'Data-saving upload', 'Turn on high-quality uploads'],
                        ['Blurry only just after publishing', 'Processing not finished', 'Wait and look again later'],
                    ]]],
                ]],
                ['Turn on high-quality uploads', [
                    'Instagram has a setting named “Upload at highest quality”. Open your profile, go to the settings menu and look for the data usage or media quality section; the exact place changes between versions. With the setting off, the app may reduce your video more on mobile data. With it on, uploads take longer, so use Wi-Fi.',
                    'Check the data saver option in the same screen too. It affects what you see, and can make you believe a perfectly good video is blurry.',
                ]],
                ['Export the right file', [
                    ['ul' => [
                        'Resolution: 1080 × 1920 for vertical video. Instagram asks for at least 720 pixels.',
                        'Frame rate: 30 frames per second. Going to 60 spreads the same data across twice as many images.',
                        'Format: MP4 with H.264 video and AAC audio, the most widely supported combination.',
                        'Bitrate: around 8 to 12 Mbps for 1080p at 30 fps is a reasonable starting point. Much more only makes the upload slower.',
                        'HDR: if colours look washed out or too bright after publishing, record in standard range (SDR) instead.',
                    ]],
                    'Uploading in 4K rarely helps. The file is reduced anyway, and you have no say in how it is done.',
                ]],
                ['Avoid compressing twice', [
                    'Each time a video is exported or sent through a messaging app, it loses detail that never returns. A common chain is: record, edit, send to a colleague by chat, download, add captions in another app, upload. That is four or five compressions before Instagram adds its own.',
                    'Keep the project in one editor until the final export. When a file must travel between devices, use a cable, cloud storage, AirDrop or Quick Share, or send it as a document in the chat app.',
                ]],
                ['Film for compression', [
                    'Compression works by describing what changes from one frame to the next. When everything moves, such as confetti, waves, leaves or a shaking camera, there is too much to describe and the image breaks into blocks. A tripod, a calm background and good light improve a published video more than a more expensive phone.',
                    'Clean the lens. It sounds trivial, but a fingerprint on the lens is among the most common causes of a hazy video.',
                ]],
                ['A one-minute checklist', [
                    ['ol' => [
                        'Lens clean, light in front of the subject, no digital zoom.',
                        'Recorded in 1080p at 30 fps.',
                        'Exported once, directly from the editor.',
                        'High-quality uploads on, Wi-Fi connected.',
                        'Checked on a second phone after a few minutes.',
                    ]],
                ]],
            ],
            'links' => [['Instagram Help Centre: Reels size and quality', 'https://help.instagram.com/1038071743007909']],
        ],

        'backup' => [
            'title' => 'How to Back Up Your Instagram Account the Official Way',
            'desc' => 'Export all your Instagram photos, videos, messages and comments with the official tool, choose between HTML and JSON, and keep a backup that lasts.',
            'h1' => 'How to back up your Instagram account the official way',
            'lead' => 'Accounts get hacked, disabled by mistake or deleted in a moment of frustration. Instagram’s own export gives you a copy of nearly everything, and you do not need to trust any third party with your password.',
            'sections' => [
                ['What the export contains', [
                    'You receive the posts, Reels and Stories kept in your account, your messages, comments, likes, followers, profile details and login history. You can request everything or only some categories.',
                    'It does not contain other people’s posts. Saved posts appear as a list of links, not as photos and videos.',
                ]],
                ['Request it step by step', [
                    ['ol' => [
                        'Open your profile, tap the menu and go to Accounts Centre.',
                        'Choose “Your information and permissions”.',
                        'Choose “Export your information” (older versions say “Download your information”) and create an export.',
                        'Select the Instagram account, then everything or just the categories you want.',
                        'Pick “Export to device”, set the date range to “All time” and choose high media quality.',
                        'Choose HTML or JSON and confirm.',
                    ]],
                    'The date range and the media quality are the two options people miss. Depending on the version, the export may default to a recent period and medium quality, which gives you an incomplete backup without any warning.',
                ]],
                ['HTML or JSON?', [
                    ['table' => [['', 'HTML', 'JSON'], [
                        ['Opens with', 'Any browser', 'Programs and scripts'],
                        ['Best for', 'Reading and browsing your memories', 'Importing into another service or analysing data'],
                        ['Choose it if', 'You just want a backup', 'You or a developer will process the data'],
                    ]]],
                    'If in doubt, pick HTML. The photos and videos are the same in both.',
                ]],
                ['When the file is ready', [
                    'Small accounts may be ready within hours, and large ones can take days. Instagram tells you when the file is available, and you collect it on the same screen where you requested it. The download is available only for a limited time, so save it as soon as you can.',
                    'A fake “your export is ready” message is an easy trick for criminals. Do not follow links in an unexpected email: open the app and check the export screen yourself.',
                ]],
                ['Store it so that it lasts', [
                    'A single copy on the same phone is not a backup. Photographers follow the 3-2-1 rule: three copies, on two kinds of storage, one of them somewhere else. For a personal account that can be simple: the phone, an external drive and a cloud folder.',
                    'The archive includes private messages and personal data. Protect it as you would a bank statement: do not leave it in the downloads folder of a shared computer, and delete temporary copies.',
                ]],
                ['How often?', [
                    'If you publish for work, every three months is sensible, and always before changing your username, passing the account to someone else or deactivating it. To save time, request only the period since your previous export and keep the archives in folders named by date, such as 2026-12.',
                ]],
            ],
            'links' => [['Instagram Help Centre: access and download your information', 'https://help.instagram.com/181231772500920']],
        ],

        'permission' => [
            'title' => 'How to Repost on Instagram with Permission (with Message Templates)',
            'desc' => 'When you need permission to repost a photo or video, how to ask for it with ready-to-use messages, and how to credit the author properly.',
            'h1' => 'How to repost someone’s work with permission',
            'lead' => 'Writing “credit to the owner” does not give you the right to publish a photo. Asking does, takes two minutes, and is accepted more often than people expect.',
            'sections' => [
                ['Who owns a post?', [
                    'As a rule, the person who took the photo or filmed the video, from the moment it was created and without any registration. Publishing it on a public profile does not change that. A public post can be seen by everyone, which is not the same as being free to use.',
                    'The person in the picture is not necessarily its author. A wedding photo normally belongs to the photographer unless a contract says otherwise. And the people who appear in it may have rights over their own image, especially when it is used to advertise something.',
                ]],
                ['Do I need to ask?', [
                    ['table' => [['What you want to do', 'Ask first?'], [
                        ['Send a post to a friend with the app’s share button', 'No, it leads to the original'],
                        ['Use Instagram’s own repost or “add to Story” feature', 'Normally no: the app credits and links the author, who can turn it off'],
                        ['Upload the file as a post on your profile', 'Yes'],
                        ['Use it in an advert, a shop or a printed product', 'Yes, in writing, with the conditions defined'],
                        ['Quote a small part to comment on or criticise it', 'Depends on the law of your country'],
                    ]]],
                    'Exceptions such as fair use or the right to quote exist, but they differ between countries and depend on the details. This guide gives general information and is not legal advice.',
                ]],
                ['Messages you can copy', [
                    'For a simple repost:',
                    ['quote' => 'Hi [name], I’m [your name] and I run @[account], about [topic]. Your [photo/video] of [subject] is wonderful. May I repost it on our profile on [date], tagging you in the image and in the first line? If you prefer that I don’t, no problem at all.'],
                    'For commercial use:',
                    ['quote' => 'Hi [name], I work with [company]. We would like to use your photo of [subject] on [where: website, Instagram adverts, packaging] for [period] in [countries]. We would credit you as [credit] and can offer [payment]. If you are interested, I’ll send a short written agreement.'],
                    'Say where, for how long and whether money is involved. Vague requests get ignored because the author imagines the worst.',
                ]],
                ['How to give credit', [
                    ['ul' => [
                        'Tag the author in the image and mention the account in the first line of the caption, not at the end after the hashtags.',
                        'Say what they did: “Photo by @name” is clearer than an isolated @.',
                        'Do not crop out signatures or cover watermarks.',
                        'Do not add filters or edit without asking. For many authors that is worse than not being credited.',
                        'Keep a screenshot of the permission with the date.',
                    ]],
                ]],
                ['No answer, or someone used yours', [
                    'Silence is not a yes. You can write once more after a week, and then look for another picture. Free libraries such as Unsplash, Pexels and Wikimedia Commons have millions; read the licence of each image, since some require attribution.',
                    'If somebody published your work without asking, start with a polite message with the link to the original, because many cases are ignorance rather than bad faith. If that does not work, Instagram has a copyright report form in its Help Centre. Keep the original files: they contain the date and are your best evidence.',
                ]],
            ],
        ],

        'security' => [
            'title' => 'How to Keep Your Instagram Account Safe: A 15-Minute Check',
            'desc' => 'A practical check-up for your Instagram account: passwords, two-factor authentication, connected apps, common scams, and what to do if you are hacked.',
            'h1' => 'Keep your Instagram account safe: a 15-minute check',
            'lead' => 'Most stolen accounts are not “hacked” in the film sense. Someone typed a password on a fake page. A few settings make that mistake far less costly.',
            'sections' => [
                ['The check, in order of importance', [
                    ['ol' => [
                        'Secure the email address linked to the account. Whoever controls it can reset every other password.',
                        'Use a long password that you use nowhere else. A password manager will create and remember it.',
                        'Turn on two-factor authentication, preferably with an authentication app. Codes by SMS are better than nothing, but a phone number can be hijacked.',
                        'Save the backup codes outside the phone. They are what you will need if you lose it.',
                        'Open the list of devices where you are logged in and remove any you do not recognise.',
                        'Review connected apps and websites, and remove those you no longer use.',
                    ]],
                    'You will find almost all of this in Accounts Centre, under “Password and security”.',
                ]],
                ['Scams that work, and why', [
                    ['table' => [['The message', 'The trick', 'What to do'], [
                        ['“Your account will be deleted for copyright infringement. Appeal here.”', 'Panic and a short deadline', 'Check account status in the app itself'],
                        ['“You have been chosen for the blue badge.”', 'Vanity', 'Verification starts only in the settings'],
                        ['“Can you vote for me? Send me the code you receive.”', 'It comes from a friend whose account was already stolen', 'Never share a code; call the friend'],
                        ['“We love your profile, download our contract.”', 'The file contains malware', 'Verify the company through its official website'],
                    ]]],
                    'All of them ask for a password, a code or an installation. Instagram lists the security emails it has really sent you in the settings, under “Recent emails” or “Emails from Instagram”. If the message is not there, it is false.',
                ]],
                ['Tools that ask you to log in', [
                    'Apps that promise followers, show “who visited your profile” or download private content often need your password to work. Once they have it, they can act as you: follow people, send messages and publish adverts. Such apps are also a frequent reason for account restrictions.',
                    'This applies to us as well. Nothing on SnapInsta.fun asks for your Instagram password. If you ever see a page with our name that does, it is not ours.',
                ]],
                ['If you have lost access', [
                    ['ol' => [
                        'Search your email for a message from Instagram about a change of address. It may contain a link to undo it.',
                        'Go to instagram.com/hacked and follow the official recovery process.',
                        'Change the password of your email account, from a device you trust.',
                        'Warn your contacts by another channel, so that they do not fall for messages sent in your name.',
                        'After recovering the account, repeat the whole check above, starting with the devices.',
                    ]],
                    'Ignore anyone offering to recover the account for money in comments or messages. It is a second scam aimed at people who have just suffered the first.',
                ]],
                ['Shared and business accounts', [
                    'Do not pass one password around the team. Give each person access through Meta’s business tools with their own login, and remove that access on the day they leave. Keep at least two trusted people as administrators, so that one lost phone does not lock everybody out.',
                ]],
            ],
            'links' => [['Instagram: help with a hacked account', 'https://www.instagram.com/hacked/']],
        ],

        'files' => [
            'title' => 'Where Downloads Go on Android, iPhone and PC, and How to Organise Them',
            'desc' => 'Find downloaded photos and videos on Android, iPhone, Windows and Mac, fix videos that will not open, free up space and organise files that last.',
            'h1' => 'Where your downloads go, and how to organise them',
            'lead' => 'The file was saved, but it is not in the gallery. In nearly every case it is in another folder, and it takes less than a minute to put it in the right place.',
            'sections' => [
                ['Find the file', [
                    ['table' => [['Device', 'Where it is', 'How to put it in the gallery'], [
                        ['Android', 'Files app (Files by Google or My Files) → Downloads', 'Usually appears by itself, in an album called Download'],
                        ['iPhone and iPad', 'Files app → Downloads', 'Open it → Share → Save Video or Save Image'],
                        ['Windows', 'Downloads folder in File Explorer', 'Move it to Pictures or Videos'],
                        ['Mac', 'Downloads folder, also in the Dock', 'Drag it into Photos'],
                    ]]],
                    'On an iPhone, the Downloads folder can be in iCloud Drive or on the device. If you see an empty one, go back to “Browse” and try the other. You can choose the location in Settings, in Safari’s “Downloads” option.',
                ]],
                ['The video does not open', [
                    ['ul' => [
                        'Compare its size. A video of a few kilobytes is not a video: the download was interrupted. Repeat it on a stable connection.',
                        'If there is sound but no image, the player may not support the video format. The free VLC player opens almost everything.',
                        'If the file has no extension, rename it so that it ends in .mp4 for videos or .jpg for photos.',
                        'If the gallery shows a grey square, wait. Thumbnails are generated in the background.',
                    ]],
                ]],
                ['Names you will understand in two years', [
                    'A file called “video(14).mp4” is lost as soon as you save it. Start with the date in year-month-day order, then the subject: “2026-12-27_carrot-cake_final.mp4”. Written this way, alphabetical order is also chronological order, on any system.',
                    'If the photo belongs to someone else and you have permission to use it, add the author’s name to the file name. Months later, it will be the only trace of whom to credit.',
                ]],
                ['Folders: fewer is better', [
                    'Three are enough for most people: “My work”, with your originals; “Reference”, with things kept for study; and “To delete”, which you empty at the end of the month. Complicated trees of subfolders are abandoned within a week.',
                    'For creators, it helps to have one folder per publication with the original video, the edited version, the cover and the caption in a text file. When you want to reuse the content, it is all there.',
                ]],
                ['Free up space without regret', [
                    ['ol' => [
                        'Sort the files by size. A handful of long videos normally takes more space than thousands of photos.',
                        'Look for duplicates. Google Photos, Files by Google and the iPhone’s Photos app all have a tool for this.',
                        'Copy what matters to a drive or the cloud, and open two or three files from the copy to confirm that they work.',
                        'Only then delete from the phone, and empty the bin, which keeps files for around 30 days.',
                    ]],
                    'Remember that synchronising is not the same as backing up. If the gallery is synchronised with the cloud, deleting a photo from the phone usually deletes it from the cloud too.',
                ]],
            ],
        ],

        'alttext' => [
            'title' => 'Accessible Instagram Posts: Alt Text, Subtitles and Contrast',
            'desc' => 'How to write alt text on Instagram, add subtitles to Reels and design readable graphics, with before-and-after examples.',
            'h1' => 'Accessible Instagram posts: alt text, subtitles and contrast',
            'lead' => 'Some of your followers listen to your photos instead of seeing them, and many watch your videos without sound. Accessible posts serve both, and take only a couple of minutes more.',
            'sections' => [
                ['What alt text is', [
                    'Alternative text is a description of the image that is read aloud by the screen readers used by blind and low-vision people. It does not appear in the post. If you do not write it, Instagram may generate one automatically, such as “may be an image of one person and food”, which says very little.',
                ]],
                ['How to add it', [
                    ['ol' => [
                        'Before publishing, on the caption screen, look for the accessibility or advanced settings and choose “Write alt text”.',
                        'For a carousel, write one description for each image.',
                        'For posts already published, open the post menu, choose “Edit” and then “Edit alt text” on the image.',
                    ]],
                    'Menu names change from time to time, but the option exists both for new and for older posts.',
                ]],
                ['Write a good description', [
                    'Imagine you are describing the photo to a friend over the telephone. Say what matters in it and leave out the rest. One or two sentences are enough.',
                    ['table' => [['Instead of', 'Write'], [
                        ['Photo', 'Chocolate cake cut in half, with raspberry filling running onto the plate.'],
                        ['Me at the beach!!', 'Ana, laughing, holds onto her straw hat on a windy beach.'],
                        ['cake recipe easy cake best cake', 'Bowl with flour, two eggs and a whisk on a wooden table.'],
                        ['Promo', 'Poster: 20% off all plants, Saturday 9 am to 1 pm.'],
                    ]]],
                    'If the image contains text, the text belongs in the description. There is no need to begin with “image of”, because the screen reader already announces it. And do not fill it with keywords: it makes listening to it unpleasant.',
                ]],
                ['Subtitles on Reels and Stories', [
                    'Many people watch with the sound off: on the bus, at work, next to a sleeping child. The captions sticker transcribes speech automatically. Always read the result, since names, numbers and regional accents are where it fails most.',
                    ['ul' => [
                        'Two lines at a time, at most.',
                        'White text on a dark, semi-transparent band can be read over any background.',
                        'Keep subtitles away from the bottom of the screen, where the app places its buttons.',
                        'Mention sounds that matter: [doorbell], [applause].',
                    ]],
                ]],
                ['Contrast, colour and movement', [
                    'Pale grey on white looks elegant in the editor and vanishes on a phone in the sun. International accessibility guidelines (WCAG) ask for a contrast ratio of at least 4.5 to 1 for normal text, and free contrast checkers calculate it for you.',
                    'Do not use colour alone to give information. In a “right and wrong” graphic, add a tick and a cross to the green and the red. And avoid rapid flashes: more than three per second can trigger seizures in people with photosensitive epilepsy.',
                ]],
                ['Small habits', [
                    ['ul' => [
                        'Capitalise each word in a hashtag: #StreetFoodLisbon is read correctly, #streetfoodlisbon may not be.',
                        'Put emoji at the end of a sentence, not in place of words. Each one is read out by name.',
                        'When you publish a poster, repeat the date, time and place in the caption.',
                    ]],
                ]],
            ],
        ],
    ],
];
