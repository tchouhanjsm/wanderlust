import {mkdir,writeFile,copyFile,rm} from 'node:fs/promises';import {join,dirname} from 'node:path';import {pages} from '../src/site.mjs';
await rm('dist',{recursive:true,force:true});await mkdir('dist/assets',{recursive:true});
for(const {path,html} of pages){const file=join('dist',path.endsWith('/')?path+'index.html':path);await mkdir(dirname(file),{recursive:true});await writeFile(file,html)}
for(const file of ['style.css','enquiry.mjs','content.mjs'])await copyFile('src/'+file,'dist/assets/'+file);
await writeFile('dist/robots.txt','User-agent: *\nDisallow: /\n');console.log('Generated '+pages.length+' pages.');
