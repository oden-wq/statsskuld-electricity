from pathlib import Path
from zipfile import ZipFile,ZIP_DEFLATED,ZipInfo
r=Path(__file__).resolve().parents[1];out=r/'dist/statsskuld-electricity-1.0.0.zip';out.parent.mkdir(exist_ok=True)
with ZipFile(out,'w',ZIP_DEFLATED) as z:
 for name in ['statsskuld-electricity.php','uninstall.php','LICENSE','readme.txt','assets/electricity.js','assets/electricity.css']:
  info=ZipInfo('statsskuld-electricity/'+name);info.external_attr=0o100644<<16;info.compress_type=ZIP_DEFLATED;z.writestr(info,(r/name).read_bytes())
print(out)
