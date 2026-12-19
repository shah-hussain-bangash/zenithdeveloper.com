import tempfile
import unittest
from pathlib import Path
from search_traffic_opportunities import analyze, load


class OpportunityTests(unittest.TestCase):
    def test_loss_overlap_and_missing_rows(self):
        a,b="https://example.com/a","https://example.com/b"
        old={("partner",a):(10,100,7),("partner",b):(3,40,14),
             ("missing",a):(4,30,5)}
        new={("partner",a):(3,60,13),("partner",b):(6,120,8),
             ("new",b):(0,25,19)}
        losses,near,overlap,missing=analyze(old,new)
        self.assertEqual(losses[0]["clicks_lost"],7)
        self.assertEqual(len(losses),1)
        self.assertEqual(near[0]["page"],b)
        self.assertEqual(overlap[0]["leader_changed"],"yes")
        self.assertEqual(len(missing),2)

    def test_tied_leader_is_unknown(self):
        rows={("q","a"):(1,40,8),("q","b"):(1,40,8)}
        self.assertEqual(analyze(rows,rows)[2][0]["leader_changed"],"unknown")

    def test_small_secondary_url_not_flagged(self):
        rows={("q","a"):(1,500,8),("q","b"):(1,20,8)}
        self.assertEqual(analyze(rows,rows)[2],[])

    def test_csv_rejects_duplicate_rows(self):
        with tempfile.TemporaryDirectory() as d:
            path=Path(d)/"bad.csv"
            path.write_text("query,page,clicks,impressions,position\nq,a,1,2,3\nq,a,1,2,3\n")
            with self.assertRaises(ValueError):
                load(path)

    def test_rejects_nonfinite_position(self):
        with tempfile.TemporaryDirectory() as d:
            path=Path(d)/"bad.csv"
            path.write_text("query,page,clicks,impressions,position\nq,a,0,2,nan\n")
            with self.assertRaises(ValueError):
                load(path)


if __name__=="__main__":
    unittest.main()
