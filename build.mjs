import { build, context } from "esbuild";

const assets = "templates/assets";

// Browsers supported by the CSS (e.g. range syntax in media queries needs Safari 16.4)
const options = {
    logLevel: "info",
    minify: true,
    legalComments: "none",
    target: ["chrome111", "firefox111", "safari16.4"],
};

const entries = [
    {
        entryPoints: [`${assets}/css/style.css`],
        outfile: `${assets}/css/style.min.css`,
    },
    {
        entryPoints: [`${assets}/js/script.js`],
        outfile: `${assets}/js/script.min.js`,
    },
];

if (process.argv.includes("--watch")) {
    for (const entry of entries) {
        const ctx = await context({ ...options, ...entry });
        await ctx.watch();
    }
    console.log("Watching for changes...");
} else {
    for (const entry of entries) {
        await build({ ...options, ...entry });
    }
}
