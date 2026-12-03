const fs=require('node:fs'), path=require('node:path');
const root=path.resolve(__dirname,'..'), dest=path.join(root,'dist');
fs.rmSync(dest,{recursive:true,force:true});
function walk(rel){for(const e of fs.readdirSync(path.join(root,rel),{withFileTypes:true})){const p=path.join(rel,e.name);if(e.isDirectory()) walk(p);else if(e.isFile()&&/\.(css|js|mjs|png|jpe?g|gif|webp|ico|svg|woff2?|ttf|eot|otf|map|avif|json)$/i.test(e.name)){const target=path.join(dest,p);fs.mkdirSync(path.dirname(target),{recursive:true});fs.copyFileSync(path.join(root,p),target);}}}
walk('public');walk('theme/frontend');

for (const file of ['app/system/database/DB.php','app/system/database/DB_driver.php','app/system/database/DB_query_builder.php','app/system/database/drivers/postgre/postgre_driver.php','app/system/core/Loader.php']) { if (!fs.existsSync(path.join(root,file))) throw new Error('AOZORA missing required file: '+file); }
console.log('AOZORA loader-fix-3: required source files present');
