const Encore = require('@symfony/webpack-encore'),
    webpack = require('webpack');

Encore
    // directory where compiled assets will be stored
    .setOutputPath('public/build/')
    // public path used by the web server to access the output path
    .setPublicPath('/build')
    // only needed for CDN's or sub-directory deploy
    //.setManifestKeyPrefix('build/')

    .copyFiles([
        {
            from: './assets/images',
            to: '../images/[path][name].[ext]'
        },
        {
            from: './assets/mobile',
            to: '../mobile/[path][name].[ext]'
        },
        {
            from: './assets/root',
            to: '../[path][name].[ext]'
        }
    ])

    .addPlugin(new webpack.IgnorePlugin(/^\.\/locale$/, /moment$/))

    .autoProvidejQuery()

    /*
     * ENTRY CONFIG
     *
     * Add 1 entry for each "page" of your app
     * (including one that's included on every page - e.g. "app")
     *
     * Each entry will result in one JavaScript file (e.g. app.js)
     * and one CSS file (e.g. app.css) if you JavaScript imports CSS.
     */
    .addStyleEntry('front_stylesheets', [
        './node_modules/bootstrap/dist/css/bootstrap.min.css',
        './node_modules/font-awesome/css/font-awesome.min.css',
        './node_modules/codemirror/lib/codemirror.css',
        './assets/css/animate.css',
        './assets/css/theme.css',
        './assets/css/user.css',
        './assets/css/providr.css'
    ])
    .addEntry('front_javascripts', './assets/js/front/front_javascripts.js')
    .addStyleEntry('admin_stylesheets', [
        './node_modules/bootstrap/dist/css/bootstrap.min.css',
        './node_modules/metismenu/dist/metisMenu.min.css',
        './node_modules/font-awesome/css/font-awesome.min.css',
        './node_modules/codemirror/lib/codemirror.css',
        /*'./node_modules/sweetalert/dist/sweetalert.css',*/
        /*'./node_modules/jquery-steps/demo/css/jquery.steps.css',*/
        './assets/css/animate.css',
        './assets/css/admin_theme.css',
        './assets/css/plugins/jquery.steps.css',
        './assets/css/admin.css',
    ])
    .addEntry('admin_javascripts', './assets/js/admin/admin_javascripts.js')
    //.addEntry('page1', './assets/js/page1.js')
    //.addEntry('page2', './assets/js/page2.js')

    // When enabled, Webpack "splits" your files into smaller pieces for greater optimization.
    //.splitEntryChunks()

    // will require an extra script tag for runtime.js
    // but, you probably want this, unless you're building a single-page app
    .enableSingleRuntimeChunk()

    /*
     * FEATURE CONFIG
     *
     * Enable & configure other features below. For a full
     * list of features, see:
     * https://symfony.com/doc/current/frontend.html#adding-more-features
     */
    .cleanupOutputBeforeBuild()
    //.enableBuildNotifications()
    .enableSourceMaps(!Encore.isProduction())
    // enables hashed filenames (e.g. app.abc123.css)
    .enableVersioning(Encore.isProduction())

    // enables @babel/preset-env polyfills
    .configureBabel(() => {}, {
        useBuiltIns: 'usage',
        corejs: 3
    })

    // enables Sass/SCSS support
    //.enableSassLoader()

    // uncomment if you use TypeScript
    //.enableTypeScriptLoader()

    // uncomment to get integrity="..." attributes on your script & link tags
    // requires WebpackEncoreBundle 1.4 or higher
    //.enableIntegrityHashes()

    // uncomment if you're having problems with a jQuery plugin
    //.autoProvidejQuery()

    // uncomment if you use API Platform Admin (composer req api-admin)
    //.enableReactPreset()
    //.addEntry('admin', './assets/js/admin.js')
;

module.exports = Encore.getWebpackConfig();
