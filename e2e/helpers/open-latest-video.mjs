import { spawn } from 'node:child_process';
import { readdir, stat } from 'node:fs/promises';
import path from 'node:path';
import process from 'node:process';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const projectRoot = path.resolve(__dirname, '..', '..');
const resultsDir = path.join(projectRoot, 'test-results');

async function findVideos(dir) {
    const entries = await readdir(dir, { withFileTypes: true }).catch(() => []);
    const videos = [];

    for (const entry of entries) {
        const fullPath = path.join(dir, entry.name);

        if (entry.isDirectory()) {
            videos.push(...await findVideos(fullPath));
            continue;
        }

        if (entry.isFile() && entry.name.endsWith('.webm')) {
            const fileStat = await stat(fullPath);
            videos.push({ path: fullPath, mtimeMs: fileStat.mtimeMs });
        }
    }

    return videos;
}

const videos = await findVideos(resultsDir);

if (videos.length === 0) {
    console.error('Nenhum video .webm encontrado em test-results.');
    process.exit(1);
}

const latest = videos.sort((a, b) => b.mtimeMs - a.mtimeMs)[0];
console.log(`Abrindo video mais recente: ${latest.path}`);

const opener = process.platform === 'darwin'
    ? 'open'
    : process.platform === 'win32'
        ? 'start'
        : 'xdg-open';

const child = process.platform === 'win32'
    ? spawn('cmd', ['/c', opener, latest.path], { stdio: 'ignore', detached: true })
    : spawn(opener, [latest.path], { stdio: 'ignore', detached: true });

child.unref();
