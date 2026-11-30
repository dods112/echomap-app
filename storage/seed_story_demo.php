$a = App\Models\Pin::where('visibility','Public')->first();
if (!$a) { echo 'Add one public pin on the map first.'; return; }
$rows = [
 ['Study sessions here','We pulled so many late-night review sessions around this spot before exams.','Campus Life',0.00018,0.00012],
 ['Waiting out the rain','A sudden downpour trapped half the class here and we ended up sharing stories and snacks.','Friendship',-0.00015,0.0002],
 ['Group photo day','Our whole section took the group picture right here on the last day of class.','History',0.0001,-0.00018],
];
foreach ($rows as [$t,$b,$th,$dlat,$dlng]) {
  App\Models\Pin::create(['user_id'=>$a->user_id,'title'=>$t,'place'=>$a->place,'body'=>$b,'theme'=>$th,'visibility'=>'Public','lat'=>$a->lat+$dlat,'lng'=>$a->lng+$dlng]);
}
echo 'added 3 test pins near '.$a->place;