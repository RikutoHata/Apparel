 <div class="search_area">
     <form method="get" action="{{route('apparel.index')}}">
         <input type="text" name="keyword" value="{{request('keyword')}}" placeholder="キーワード検索">
         <button type="submit">検索</button>
     </form>
 </div>