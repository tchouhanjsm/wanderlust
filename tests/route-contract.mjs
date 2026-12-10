import {execFileSync} from 'node:child_process';
export const publicRoutes=JSON.parse(execFileSync('php',['-r','require "app/bootstrap.php"; echo json_encode(array_keys(routes()));'],{encoding:'utf8'}));
