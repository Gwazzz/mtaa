const searchBusinesses = async (
  keyword,
  city
) => {

  const [rows] = await db.query(
    `
    SELECT
      b.*,
      c.name AS category

    FROM businesses b

    LEFT JOIN categories c
    ON b.category_id = c.id

    WHERE
    b.status = 'approved'

    AND
    (
      b.business_name LIKE ?
      OR c.name LIKE ?
      OR b.description LIKE ?
    )

    AND
    b.city LIKE ?

    ORDER BY

    b.featured DESC,

    b.rating DESC
    `,
    [
      `%${keyword}%`,
      `%${keyword}%`,
      `%${keyword}%`,
      `%${city}%`
    ]
  );

  return rows;
};